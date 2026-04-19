<?php

namespace App\Http\Controllers;

use App\Models\Rute;
use Illuminate\Http\Request;

class RuteController extends Controller
{
    public function index(Request $request)
    {
        $query = Rute::query();

        if ($request->filled('q')) {
            $searchTerm = $request->q;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('kota_asal', 'like', '%' . $searchTerm . '%')
                  ->orWhere('kota_tujuan', 'like', '%' . $searchTerm . '%');
            });
        }

        if ($request->filled('is_aktif')) {
            $is_aktif = $request->is_aktif === 'aktif' ? 1 : 0;
            $query->where('is_aktif', $is_aktif);
        }

        $rutes = $query->paginate(15);

        return view('rute.index', compact('rutes'));
    }

    public function create()
    {
        return view('rute.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kota_asal' => 'required|string|max:100',
            'kota_tujuan' => 'required|string|max:100',
            'durasi_menit' => 'required|integer|min:1',
            'jarak_km' => 'required|numeric|min:0.1',
            'is_aktif' => 'nullable'
        ]);
        
        $validated['is_aktif'] = $request->has('is_aktif');

        Rute::create($validated);

        return redirect()->route('rute.index')->with('success', 'Rute berhasil ditambahkan.');
    }

    public function edit(Rute $rute)
    {
        return view('rute.edit', compact('rute'));
    }

    public function update(Request $request, Rute $rute)
    {
        $validated = $request->validate([
            'kota_asal' => 'required|string|max:100',
            'kota_tujuan' => 'required|string|max:100',
            'durasi_menit' => 'required|integer|min:1',
            'jarak_km' => 'required|numeric|min:0.1',
            'is_aktif' => 'nullable'
        ]);
        
        $validated['is_aktif'] = $request->has('is_aktif');

        $rute->update($validated);

        return redirect()->route('rute.index')->with('success', 'Rute berhasil diperbarui.');
    }

    public function destroy(Rute $rute)
    {
        $hasJadwalAktif = $rute->jadwals()
            ->whereIn('status', ['tersedia', 'penuh'])
            ->exists();

        if ($hasJadwalAktif) {
            return redirect()->back()->with('error', 'Rute tidak bisa dihapus, masih ada jadwal aktif.');
        }

        // Set non aktif jika tidak ingin didelete permanen atau delete
        $rute->delete();

        return redirect()->route('rute.index')->with('success', 'Rute berhasil dihapus.');
    }
}
