<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\Rute;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = Jadwal::with(['rute', 'armada']);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_berangkat', $request->tanggal);
        }

        if ($request->filled('rute_id')) {
            $query->where('rute_id', $request->rute_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $query->orderBy('tanggal_berangkat', 'desc')->orderBy('jam_berangkat', 'asc');

        $jadwals = $query->paginate(15);
        $rutes = Rute::where('is_aktif', true)->get();

        return view('jadwal.index', compact('jadwals', 'rutes'));
    }

    public function create()
    {
        $rutes = Rute::where('is_aktif', true)->get();
        $armadas = Armada::where('status', 'aktif')->get();
        return view('jadwal.create', compact('rutes', 'armadas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rute_id' => 'required|exists:rutes,id',
            'armada_id' => 'required|exists:armadas,id',
            'tanggal_berangkat' => 'required|date|after_or_equal:today',
            'jam_berangkat' => 'required|date_format:H:i',
            'jam_tiba' => 'nullable|date_format:H:i',
            'harga' => 'required|numeric|min:1000',
            'catatan' => 'nullable|string|max:500',
        ]);

        $armada = Armada::findOrFail($validated['armada_id']);
        $validated['sisa_kursi'] = $armada->kapasitas;
        $validated['status'] = 'tersedia';

        Jadwal::create($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show(Jadwal $jadwal)
    {
        $jadwal->load([
            'rute', 
            'armada.kursis', 
            'pemesanans' => function($q) {
                $q->whereNotIn('status', ['dibatalkan', 'kedaluwarsa']);
            },
            'pemesanans.user', 
            'pemesanans.detailPemesanans.kursi'
        ]);

        // Mapping terpesan
        $kursiTerpesanIds = [];
        foreach($jadwal->pemesanans as $pesanan) {
            foreach($pesanan->detailPemesanans as $detail) {
                $kursiTerpesanIds[] = $detail->kursi_id;
            }
        }

        return view('jadwal.show', compact('jadwal', 'kursiTerpesanIds'));
    }

    public function edit(Jadwal $jadwal)
    {
        $rutes = Rute::where('is_aktif', true)->get();
        $armadas = Armada::where('status', 'aktif')->get();
        return view('jadwal.edit', compact('jadwal', 'rutes', 'armadas'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'rute_id' => 'required|exists:rutes,id',
            'armada_id' => 'required|exists:armadas,id',
            'tanggal_berangkat' => 'required|date',
            'jam_berangkat' => 'required|date_format:H:i',
            'jam_tiba' => 'nullable|date_format:H:i',
            'harga' => 'required|numeric|min:1000',
            'catatan' => 'nullable|string|max:500',
        ]);

        $armada = Armada::findOrFail($validated['armada_id']);
        
        $terpesan = \App\Models\DetailPemesanan::whereHas('pemesanan', function($q) use ($jadwal) {
            $q->where('jadwal_id', $jadwal->id)
              ->whereIn('status', ['menunggu_pembayaran', 'dibayar', 'terkonfirmasi']); 
        })->count();

        $sisa = $armada->kapasitas - $terpesan;
        $validated['sisa_kursi'] = $sisa < 0 ? 0 : $sisa;

        // Optionally update status if it becomes full or not from edit form
        if ($request->has('status')) {
             $validated['status'] = $request->status;
        } else {
             if ($validated['sisa_kursi'] == 0 && $jadwal->status == 'tersedia') {
                 $validated['status'] = 'penuh';
             }
        }

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        // Cek pemesanan aktif
        $adaPemesanan = $jadwal->pemesanans()
            ->whereIn('status', ['menunggu_pembayaran', 'dibayar', 'terkonfirmasi'])
            ->exists();

        if ($adaPemesanan) {
            return redirect()->back()->with('error', 'Jadwal tidak bisa dibatalkan/dihapus karena masih ada pemesanan yang aktif.');
        }

        $jadwal->update(['status' => 'dibatalkan']);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dibatalkan.');
    }

    public function duplicate(Jadwal $jadwal)
    {
        $newJadwal = $jadwal->replicate();
        $newJadwal->tanggal_berangkat = null;
        $newJadwal->status = 'tersedia';
        $newJadwal->sisa_kursi = $jadwal->armada->kapasitas;
        $newJadwal->save();

        return redirect()->route('jadwal.edit', $newJadwal->id)
                         ->with('info', 'Jadwal berhasil diduplikasi. Silakan tentukan tanggal keberangkatan.');
    }

    public function selesaiJadwal($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        if (!in_array($jadwal->status, ['tersedia', 'penuh', 'terkonfirmasi'])) {
            return redirect()->back()->with('error',
                'Jadwal tidak bisa ditandai selesai.');
        }

        // Update jadwal
        $jadwal->update(['status' => 'selesai']);

        // Update semua pemesanan terkonfirmasi di jadwal ini
        $jadwal->pemesanans()
            ->where('status', 'terkonfirmasi')
            ->update(['status' => 'selesai']);

        $jumlah = $jadwal->pemesanans()->where('status', 'selesai')->count();

        return redirect()->back()->with('success',
            "Jadwal selesai. {$jumlah} pemesanan telah diupdate.");
    }
}
