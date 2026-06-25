<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaporanPernikahan;
use App\Models\Kecamatan;
use App\Models\AktivitasLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        AktivitasLog::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Membuka Dashboard Statistik',
            'ip_address' => $request->ip()
        ]);

        $kecamatans = Kecamatan::all();

        $query = LaporanPernikahan::query();

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_perkawinan', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_perkawinan', '<=', $request->end_date);
        }
        if ($request->filled('id_kecamatan')) {
            $query->where('id_kecamatan', $request->id_kecamatan);
        }
        if ($request->filled('status_validasi')) {
            $query->where('status_validasi', $request->status_validasi);
        }

        $summaryQuery = LaporanPernikahan::query();
        if ($request->filled('start_date')) {
            $summaryQuery->whereDate('tanggal_perkawinan', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $summaryQuery->whereDate('tanggal_perkawinan', '<=', $request->end_date);
        }
        if ($request->filled('id_kecamatan')) {
            $summaryQuery->where('id_kecamatan', $request->id_kecamatan);
        }

        $totalReports = (clone $summaryQuery)->count();
        $verifiedReports = (clone $summaryQuery)->where('status_validasi', 'verified')->count();
        $pendingReports = (clone $summaryQuery)->where('status_validasi', 'pending')->count();
        $rejectedReports = (clone $summaryQuery)->where('status_validasi', 'rejected')->count();

        $monthlyData = (clone $query)
            ->select(
                DB::raw("DATE_FORMAT(tanggal_perkawinan, '%Y-%m') as month"),
                DB::raw('count(*) as total')
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $kecamatanData = (clone $query)
            ->join('kecamatan', 'laporan_pernikahan.id_kecamatan', '=', 'kecamatan.id_kecamatan')
            ->select('kecamatan.nama_kecamatan', DB::raw('count(*) as total'))
            ->groupBy('kecamatan.nama_kecamatan')
            ->get();

        $statusData = (clone $query)
            ->select('status_validasi', DB::raw('count(*) as total'))
            ->groupBy('status_validasi')
            ->get();

        $recentLogs = AktivitasLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'kecamatans',
            'totalReports',
            'verifiedReports',
            'pendingReports',
            'rejectedReports',
            'monthlyData',
            'kecamatanData',
            'statusData',
            'recentLogs'
        ));
    }
}
