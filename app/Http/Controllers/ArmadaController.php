<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Kursi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArmadaController extends Controller
{
    public function index(Request $request)
    {
        $query = Armada::query();

        if ($request->filled('q')) {
            $searchTerm = $request->q;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('nama', 'like', '%' . $searchTerm . '%')
                  ->orWhere('plat_nomor', 'like', '%' . $searchTerm . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $armadas = $query->paginate(15);

        return view('armada.index', compact('armadas'));
    }

    public function create()
    {
        return view('armada.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|string|max:50',
            'plat_nomor' => 'required|string|unique:armadas,plat_nomor',
            'kapasitas' => 'required|integer|min:1|max:60',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:aktif,perawatan,tidak_aktif',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('armada', 'public');
        }

        $armada = Armada::create($validated);

        // Auto-generate Kursi
        $letters = ['A', 'B', 'C', 'D'];
        for ($i = 0; $i < $armada->kapasitas; $i++) {
            $row = floor($i / 4) + 1;
            $col = $i % 4;
            $nomor_kursi = $letters[$col] . $row;
            
            // Adjust tipe based on column: A, D = window; B, C = aisle
            $tipe = in_array($col, [1, 2]) ? 'aisle' : 'window';

            Kursi::create([
                'armada_id' => $armada->id,
                'nomor_kursi' => $nomor_kursi,
                'tipe' => $tipe,
            ]);
        }

        return redirect()->route('armada.index')->with('success', 'Armada berhasil ditambahkan dan kursi otomatis di-generate.');
    }

    public function show(Armada $armada)
    {
        $armada->load('kursis');
        return view('armada.show', compact('armada'));
    }

    public function edit(Armada $armada)
    {
        return view('armada.edit', compact('armada'));
    }

    public function update(Request $request, Armada $armada)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|string|max:50',
            'plat_nomor' => 'required|string|unique:armadas,plat_nomor,' . $armada->id,
            'kapasitas' => 'required|integer|min:1|max:60',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:aktif,perawatan,tidak_aktif',
        ]);

        if ($request->hasFile('foto')) {
            if ($armada->foto) {
                Storage::disk('public')->delete($armada->foto);
            }
            $validated['foto'] = $request->file('foto')->store('armada', 'public');
        }
        
        $armada->update($validated);

        return redirect()->route('armada.index')->with('success', 'Armada berhasil diperbarui.');
    }

    public function destroy(Armada $armada)
    {
        $hasJadwalAktif = $armada->jadwals()
            ->whereIn('status', ['tersedia', 'penuh'])
            ->exists();

        if ($hasJadwalAktif) {
            return redirect()->back()->with('error', 'Armada tidak bisa dihapus, armada masih digunakan dalam jadwal aktif.');
        }

        if ($armada->foto) {
            Storage::disk('public')->delete($armada->foto);
        }
        
        $armada->kursis()->delete();
        $armada->delete();

        return redirect()->route('armada.index')->with('success', 'Armada berhasil dihapus beserta seluruh letak kursinya.');
    }
}
