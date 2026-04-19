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
        $today = Carbon::today();
        
        $totalPemesananHariIni = Pemesanan::whereDate('created_at', $today)->count();
        
        $totalPemesananBulanIni = Pemesanan::whereMonth('created_at', $today->month)
                                           ->whereYear('created_at', $today->year)
                                           ->count();
                                           
        $pendapatanBulanIni = Pemesanan::whereMonth('created_at', $today->month)
                                       ->whereYear('created_at', $today->year)
                                       ->where('status', 'terkonfirmasi')
                                       ->sum('total_harga');
                                       
        $jadwalHariIni = Jadwal::with(['rute', 'armada'])
                               ->whereDate('tanggal_berangkat', $today)
                               ->get();
                               
        $rutePopuler = Rute::select('rutes.*', DB::raw('COUNT(pemesanans.id) as pemesanan_count'))
                           ->join('jadwals', 'rutes.id', '=', 'jadwals.rute_id')
                           ->join('pemesanans', 'jadwals.id', '=', 'pemesanans.jadwal_id')
                           ->groupBy('rutes.id')
                           ->orderByDesc('pemesanan_count')
                           ->limit(5)
                           ->get();
                           
        // Tren pemesanan 7 hari terakhir
        $trenPemesanan = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Pemesanan::whereDate('created_at', $date)->count();
            $trenPemesanan->push([
                'tanggal' => $date->format('d M'),
                'jumlah'  => $count
            ]);
        }

        return view('dashboard.index', compact(
            'totalPemesananHariIni',
            'totalPemesananBulanIni',
            'pendapatanBulanIni',
            'jadwalHariIni',
            'rutePopuler',
            'trenPemesanan'
        ));
    }
}
