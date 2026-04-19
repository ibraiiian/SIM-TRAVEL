<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\Pembayaran;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    public function search(Request $request)
    {
        $kota_asal = $request->input('kota_asal');
        $kota_tujuan = $request->input('kota_tujuan');
        $tanggal_berangkat = $request->input('tanggal_berangkat');
        
        // Extract number of passengers nicely (e.g. "1 Orang" -> 1)
        $jumlah_raw = $request->input('jumlah_penumpang', '1');
        $jumlah_penumpang = (int) filter_var($jumlah_raw, FILTER_SANITIZE_NUMBER_INT) ?: 1;

        $hasil = collect();

        if ($request->has('tanggal_berangkat') && $request->has('kota_asal')) {
            $hasil = Jadwal::with(['rute', 'armada'])
                ->where('status', 'tersedia')
                ->whereDate('tanggal_berangkat', $tanggal_berangkat)
                ->whereHas('rute', function ($q) use ($kota_asal, $kota_tujuan) {
                    if ($kota_asal) {
                        $q->where('kota_asal', 'like', "%$kota_asal%");
                    }
                    if ($kota_tujuan) {
                        $q->where('kota_tujuan', 'like', "%$kota_tujuan%");
                    }
                })
                ->where('sisa_kursi', '>=', $jumlah_penumpang)
                ->get();
        }

        return view('pemesanan.cari', compact('hasil', 'jumlah_penumpang'));
    }

    public function create(Jadwal $jadwal, Request $request)
    {
        $jumlahPenumpang = (int) $request->query('jumlah_penumpang', 1);
        
        $jadwal->load(['rute', 'armada.kursis']);

        // Ambil ID kursi yang sudah terpesan (status belum dibatalkan/kedaluwarsa)
        $kursiTerpesan = DetailPemesanan::whereHas('pemesanan', function ($q) use ($jadwal) {
            $q->where('jadwal_id', $jadwal->id)
              ->whereIn('status', ['menunggu_pembayaran', 'terkonfirmasi', 'lunas', 'dibayar']);
        })->pluck('kursi_id')->toArray();

        return view('pemesanan.create', compact('jadwal', 'kursiTerpesan', 'jumlahPenumpang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'jumlah_penumpang' => 'required|integer|min:1',
            'kursi_ids' => 'required|array|min:1',
            'kursi_ids.*' => 'exists:kursis,id',
            'penumpang' => 'required|array',
            'penumpang.*.nama' => 'required|string|max:100',
            'penumpang.*.no_hp' => 'required|regex:/^08[0-9]{8,11}$/',
            'penumpang.*.nik' => 'nullable|digits:16',
        ]);

        if (count($request->kursi_ids) != $request->jumlah_penumpang) {
            return back()->with('error', 'Jumlah kursi yang dipilih tidak sesuai dengan jumlah penumpang yang diinput.')->withInput();
        }

        try {
            DB::beginTransaction();

            $jadwal = Jadwal::lockForUpdate()->findOrFail($request->jadwal_id);

            if ($jadwal->sisa_kursi < $request->jumlah_penumpang) {
                DB::rollBack();
                return back()->with('error', 'Sisa kursi tidak mencukupi untuk jumlah penumpang.')->withInput();
            }

            // Double-check kursi
            $kursiTerpesan = DetailPemesanan::whereHas('pemesanan', function($q) use ($jadwal) {
                $q->where('jadwal_id', $jadwal->id)
                  ->whereIn('status', ['menunggu_pembayaran', 'terkonfirmasi', 'lunas', 'dibayar']);
            })->whereIn('kursi_id', $request->kursi_ids)->exists();

            if ($kursiTerpesan) {
                DB::rollBack();
                return back()->with('error', 'Maaf, beberapa kursi yang Anda pilih baru saja dipesan oleh orang lain. Silakan pilih kursi lain.')->withInput();
            }

            // Create Pemesanan
            $noBooking = 'TRV-' . date('Ymd') . '-' . strtoupper(Str::random(4));
            $totalHarga = $jadwal->harga * $request->jumlah_penumpang;
            $batasBayar = now()->addHours(2);

            $pemesanan = Pemesanan::create([
                'user_id' => auth()->id(),
                'jadwal_id' => $jadwal->id,
                'no_booking' => $noBooking,
                'jumlah_penumpang' => $request->jumlah_penumpang,
                'total_harga' => $totalHarga,
                'status' => 'menunggu_pembayaran',
                'batas_bayar' => $batasBayar,
            ]);

            // Save details
            foreach ($request->kursi_ids as $index => $kursi_id) {
                // In array, keys might be index, just access values
                $penumpang = array_values($request->penumpang)[$index];
                DetailPemesanan::create([
                    'pemesanan_id' => $pemesanan->id,
                    'kursi_id' => $kursi_id,
                    'nama_penumpang' => $penumpang['nama'],
                    'no_hp' => $penumpang['no_hp'],
                    'nik' => $penumpang['nik'] ?? null,
                ]);
            }

            // Create Pembayaran stub
            Pembayaran::create([
                'pemesanan_id' => $pemesanan->id,
                'jumlah' => $totalHarga,
                'status' => 'pending',
                'metode_pembayaran' => 'transfer', // default
            ]);

            // Not using PemesananObserver for now since status isn't terkonfirmasi yet.
            // Status is 'menunggu_pembayaran'. Seat reduction is done on 'terkonfirmasi'.
            // Actually usually booking deducts seats immediately! 
            // In Sim-Travel PemesananObserver handles it when it changes to 'terkonfirmasi'. 
            // This means another person could book while waiting. 
            // Better to decrease sisa_kursi immediately. But since Observer reduces when terkonfirmasi... 
            // Wait, previous instructions for Observer: "Ketika status pemesanan berubah ke 'terkonfirmasi' -> kurangi jadwal->sisa_kursi"
            // So sisa_kursi is only reduced when confirmed! This fits.
            // But wait, what if two people order pending status? They would occupy the same seat... 
            // Ah, the validation $kursiTerpesan already excludes 'menunggu_pembayaran' so no one else can pick the seat, EVEN THOUGH sisa_kursi is not reduced.

            DB::commit();

            return redirect()->route('pemesanan.show', $pemesanan->id)->with('success', 'Pemesanan berhasil dibuat, silahkan cek instruksi pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Pemesanan $pemesanan)
    {
        $pemesanan->load(['jadwal.rute', 'jadwal.armada', 'detailPemesanans.kursi', 'pembayaran']);
        return view('pemesanan.show', compact('pemesanan'));
    }
}
