<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Notifications\PemesananBaruNotification;
use App\Notifications\PemesananDikonfirmasiNotification;
use App\Notifications\PemesananDibatalkanNotification;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemesanan::with(['user', 'jadwal.rute', 'jadwal.armada']);

        // Filter for regular users
        if (!auth()->user()->hasRole(['super_admin', 'admin_operasional'])) {
            $query->where('user_id', auth()->id());
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('created_at', [
                $request->tanggal_dari . ' 00:00:00', 
                $request->tanggal_sampai . ' 23:59:59'
            ]);
        }

        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('no_booking', 'like', '%' . $request->q . '%')
                  ->orWhereHas('user', function($q2) use ($request) {
                      $q2->where('name', 'like', '%' . $request->q . '%');
                  });
            });
        }

        $pemesanans = $query->latest()->paginate(15);
        $pemesanans->appends($request->all());

        // Clone base query without filters for stats
        $baseQuery = Pemesanan::query();
        if (!auth()->user()->hasRole(['super_admin', 'admin_operasional'])) {
            $baseQuery->where('user_id', auth()->id());
        }

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'menunggu' => (clone $baseQuery)->where('status', 'menunggu_pembayaran')->count(),
            'terkonfirmasi' => (clone $baseQuery)->whereIn('status', ['terkonfirmasi', 'lunas'])->count(),
            'dibatalkan' => (clone $baseQuery)->where('status', 'dibatalkan')->count(),
        ];

        return view('pemesanan.index', compact('pemesanans', 'stats'));
    }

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

            // Double-check kursi belum dipesan orang lain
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
                'metode_pembayaran' => 'transfer',
            ]);

            DB::commit();

            // Notify all admins about new booking
            $pemesanan->load('user');
            $admins = User::role(['super_admin', 'admin_operasional'])->get();
            Notification::send($admins, new PemesananBaruNotification($pemesanan));

            return redirect()->route('pemesanan.show', $pemesanan->id)->with('success', 'Pemesanan berhasil dibuat, silahkan cek instruksi pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Pemesanan $pemesanan)
    {
        // Auth check: Is own booking or is admin?
        if ($pemesanan->user_id !== auth()->id() && !auth()->user()->hasRole(['super_admin', 'admin_operasional'])) {
            return redirect()->route('dashboard')->with('error', 'Akses ke pemesanan ini ditolak.');
        }

        $pemesanan->load(['jadwal.rute', 'jadwal.armada', 'detailPemesanans.kursi', 'pembayaran']);
        return view('pemesanan.show', compact('pemesanan'));
    }

    public function konfirmasi(Request $request, Pemesanan $pemesanan)
    {
        $request->validate([
            'metode_pembayaran' => 'required|string|max:50',
            'bukti_pembayaran' => 'nullable|image|max:2048',
            'jumlah_bayar' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();

            $pembayaran = $pemesanan->pembayaran;
            if (!$pembayaran) {
                $pembayaran = Pembayaran::create([
                    'pemesanan_id' => $pemesanan->id,
                    'status' => 'pending',
                    'jumlah' => $pemesanan->total_harga
                ]);
            }

            if ($request->hasFile('bukti_pembayaran')) {
                $path = $request->file('bukti_pembayaran')->store('public/pembayaran');
                $pembayaran->bukti_pembayaran = $path;
            }

            $pembayaran->metode_pembayaran = $request->metode_pembayaran;
            $pembayaran->jumlah = $request->jumlah_bayar;
            $pembayaran->status = 'lunas';
            $pembayaran->tanggal_bayar = now();
            $pembayaran->save();

            // Status ganti terkonfirmasi, Observer secara otomatis melacak seats
            $pemesanan->update(['status' => 'terkonfirmasi']);

            DB::commit();

            // Notify pelanggan bahwa pesanan dikonfirmasi
            $pemesanan->user->notify(new PemesananDikonfirmasiNotification($pemesanan));

            return redirect()->back()->with('success', 'Pemesanan berhasil dikonfirmasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses konfirmasi: ' . $e->getMessage());
        }
    }

    public function batal(Request $request, Pemesanan $pemesanan)
    {
        $isAdmin = auth()->user()->hasRole(['super_admin', 'admin_operasional']);
        
        // Pelanggan hanya bisa batalkan jika status menunggu
        if (!$isAdmin) {
            if ($pemesanan->user_id !== auth()->id()) {
                return redirect()->back()->with('error', 'Tidak dapat membatalkan pesanan ini.');
            }
            if ($pemesanan->status !== 'menunggu_pembayaran') {
                return redirect()->back()->with('error', 'Pesanan Anda ini sudah tidak bisa lagi dibatalkan secara manual melalui sistem.');
            }
        }

        $request->validate([
            'catatan_pembatalan' => $isAdmin ? 'required|string|max:255' : 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $alasan = $request->catatan_pembatalan ?? 'Dibatalkan oleh Pelanggan';

            $pemesanan->update([
                'status' => 'dibatalkan',
                'catatan_pembatalan' => $alasan,
            ]);

            // Jika ada pembayaran, opsional ditandai gagal/refund sesuai kebutuhan.
            if ($pemesanan->pembayaran) {
                if ($pemesanan->pembayaran->status === 'pending') {
                    $pemesanan->pembayaran->update(['status' => 'gagal']);
                }
            }

            DB::commit();

            // Notify pelanggan jika admin yang membatalkan
            if ($isAdmin && $pemesanan->user_id !== auth()->id()) {
                $pemesanan->user->notify(new PemesananDibatalkanNotification($pemesanan, $alasan));
            }

            return redirect()->back()->with('success', 'Pemesanan telah dibatalkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membatalkan pesanan.');
        }
    }

    public function selesai($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        // Hanya pemesanan terkonfirmasi yang bisa diselesaikan
        if ($pemesanan->status !== 'terkonfirmasi') {
            return redirect()->back()->with('error',
                'Hanya pemesanan terkonfirmasi yang bisa ditandai selesai.');
        }

        $pemesanan->update(['status' => 'selesai']);

        // Cek apakah semua pemesanan terkonfirmasi di jadwal ini sudah selesai
        // Jika iya, update juga status jadwalnya
        $masihAda = Pemesanan::where('jadwal_id', $pemesanan->jadwal_id)
            ->where('status', 'terkonfirmasi')
            ->exists();

        if (!$masihAda) {
            $pemesanan->jadwal->update(['status' => 'selesai']);
        }

        return redirect()->back()->with('success',
            'Pemesanan berhasil ditandai selesai.');
    }

    public function tiket(Pemesanan $pemesanan)
    {
        // Auth check: Is own booking or is admin?
        if ($pemesanan->user_id !== auth()->id() && !auth()->user()->hasRole(['super_admin', 'admin_operasional'])) {
            return redirect()->route('dashboard')->with('error', 'Akses ke pemesanan ini ditolak.');
        }

        if ($pemesanan->status !== 'terkonfirmasi') {
            return redirect()->back()->with('error', 'Tiket hanya dapat diunduh untuk pesanan yang telah terkonfirmasi.');
        }

        $pemesanan->load(['jadwal.rute', 'jadwal.armada', 'detailPemesanans.kursi', 'pembayaran', 'user']);

        $pdf = Pdf::loadView('pemesanan.tiket-pdf', compact('pemesanan'));
        
        return $pdf->download("Tiket-{$pemesanan->no_booking}.pdf");
    }
}
