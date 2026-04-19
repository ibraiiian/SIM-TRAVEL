<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Rute;
use App\Models\Armada;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PemesananExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private function buildPemesananQuery(Request $request)
    {
        $query = Pemesanan::with(['user', 'jadwal.rute', 'jadwal.armada']);

        $date_from = $request->input('date_from', Carbon::now()->startOfMonth()->toDateString());
        $date_to = $request->input('date_to', Carbon::now()->toDateString());

        $query->whereBetween('created_at', [$date_from . ' 00:00:00', $date_to . ' 23:59:59']);

        if ($request->filled('rute_id')) {
            $query->whereHas('jadwal.rute', function ($q) use ($request) {
                $q->where('id', $request->rute_id);
            });
        }

        if ($request->filled('armada_id')) {
            $query->whereHas('jadwal.armada', function ($q) use ($request) {
                $q->where('id', $request->armada_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query->latest();
    }

    public function pemesanan(Request $request)
    {
        $query = $this->buildPemesananQuery($request);
        
        $pemesanans = $query->paginate(20)->appends($request->all());
        
        // Calculate Total Pendapatan based on query
        // Only include "terkonfirmasi" / valid stats in earnings or you can sum everything
        // based on the query results. For safety, let's just sum what's fetched.
        $totalPendapatan = (clone $query)->whereIn('status', ['terkonfirmasi', 'lunas'])->sum('total_harga');

        $rutes = Rute::all();
        $armadas = Armada::all();
        
        $filter = [
            'date_from' => $request->input('date_from', Carbon::now()->startOfMonth()->toDateString()),
            'date_to' => $request->input('date_to', Carbon::now()->toDateString()),
            'rute_id' => $request->input('rute_id'),
            'armada_id' => $request->input('armada_id'),
            'status' => $request->input('status'),
        ];

        return view('laporan.pemesanan', compact('pemesanans', 'rutes', 'armadas', 'filter', 'totalPendapatan'));
    }

    public function pendapatan()
    {
        $tahunIni = now()->year;

        // Rekap per bulan
        $rekapBulan = Pemesanan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total_transaksi, SUM(total_harga) as pendapatan')
            ->whereIn('status', ['terkonfirmasi', 'lunas'])
            ->whereYear('created_at', $tahunIni)
            ->groupBy('bulan')
            ->get()
            ->keyBy('bulan');

        // Rekap per rute
        $ruteTeratas = Pemesanan::selectRaw('rutes.kota_asal, rutes.kota_tujuan, COUNT(pemesanans.id) as total, SUM(pemesanans.total_harga) as pendapatan')
            ->join('jadwals', 'pemesanans.jadwal_id', '=', 'jadwals.id')
            ->join('rutes', 'jadwals.rute_id', '=', 'rutes.id')
            ->whereIn('pemesanans.status', ['terkonfirmasi', 'lunas'])
            ->groupBy('rutes.id', 'rutes.kota_asal', 'rutes.kota_tujuan')
            ->orderByDesc('pendapatan')
            ->limit(10)
            ->get();

        return view('laporan.pendapatan', compact('rekapBulan', 'ruteTeratas', 'tahunIni'));
    }

    public function exportExcel(Request $request)
    {
        $filter = $request->only(['date_from', 'date_to', 'rute_id', 'armada_id', 'status']);
        return Excel::download(new PemesananExport($filter), 'laporan-pemesanan.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = $this->buildPemesananQuery($request);
        $pemesanans = $query->get();
        $totalPendapatan = $pemesanans->whereIn('status', ['terkonfirmasi', 'lunas'])->sum('total_harga');
        
        $filter = [
            'date_from' => $request->input('date_from', Carbon::now()->startOfMonth()->toDateString()),
            'date_to' => $request->input('date_to', Carbon::now()->toDateString()),
        ];

        $pdf = Pdf::loadView('laporan.pemesanan-pdf', compact('pemesanans', 'totalPendapatan', 'filter'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan-pemesanan.pdf');
    }
}
