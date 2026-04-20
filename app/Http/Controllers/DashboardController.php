<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Jadwal;
use App\Models\Rute;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Pelanggan tidak perlu lihat dashboard admin → redirect ke pencarian jadwal
        if (!auth()->user()->hasRole(['super_admin', 'admin_operasional'])) {
            return redirect()->route('pemesanan.cari');
        }

        $stats = [
            'pemesanan_hari_ini' => Pemesanan::whereDate('created_at', today())->count(),
            'pemesanan_bulan_ini' => Pemesanan::whereMonth('created_at', now()->month)->count(),
            'pendapatan_bulan_ini' => Pemesanan::where('status','terkonfirmasi')
                ->whereMonth('created_at', now()->month)->sum('total_harga'),
            'jadwal_hari_ini' => Jadwal::whereDate('tanggal_berangkat', today())->count(),
            'pemesanan_menunggu' => Pemesanan::whereIn('status', ['menunggu', 'menunggu_pembayaran'])->count(),
        ];

        // Data grafik: 30 hari terakhir
        $trenPemesanan = Pemesanan::selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->where('created_at', '>=', now()->subDays(29)->startOfDay())
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');
        
        // Fill tanggal yang kosong dengan 0
        $labels = [];
        $data = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $labels[] = date('d/m', strtotime($date));
            $data[] = $trenPemesanan[$date]->total ?? 0;
        }

        // 5 rute terpopuler
        $rutePopuler = Rute::withCount(['jadwals as total_pemesanan' => function($q) {
            $q->join('pemesanans','pemesanans.jadwal_id','=','jadwals.id')
              ->where('pemesanans.status','!=','dibatalkan');
        }])->orderByDesc('total_pemesanan')->take(5)->get();

        $maxPopuler = $rutePopuler->max('total_pemesanan') ?: 1;

        // Jadwal hari ini
        $jadwalHariIni = Jadwal::with(['rute','armada'])
            ->whereDate('tanggal_berangkat', today())
            ->orderBy('jam_berangkat')->get();

        return view('dashboard.index', compact('stats', 'labels', 'data', 'rutePopuler', 'jadwalHariIni', 'maxPopuler'));
    }
}
