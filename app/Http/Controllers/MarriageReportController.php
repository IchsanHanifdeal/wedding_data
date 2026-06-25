<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaporanPernikahan;
use App\Models\Kecamatan;
use App\Models\AktivitasLog;
use Illuminate\Support\Facades\Auth;

class MarriageReportController extends Controller
{
    public function index(Request $request)
    {
        $query = LaporanPernikahan::with(['kecamatan', 'creator', 'validator', 'updater']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nomor_akta_nikah', 'like', "%{$search}%")
                  ->orWhere('nama_suami', 'like', "%{$search}%")
                  ->orWhere('nik_suami', 'like', "%{$search}%")
                  ->orWhere('nama_istri', 'like', "%{$search}%")
                  ->orWhere('nik_istri', 'like', "%{$search}%");
            });
        }

        if ($request->filled('id_kecamatan')) {
            $query->where('id_kecamatan', $request->id_kecamatan);
        }
        if ($request->filled('status_validasi')) {
            $query->where('status_validasi', $request->status_validasi);
        }

        $reports = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $kecamatans = Kecamatan::all();

        return view('marriage_reports.index', compact('reports', 'kecamatans'));
    }

    public function create()
    {
        $kecamatans = Kecamatan::all();
        return view('marriage_reports.create', compact('kecamatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_perkawinan' => 'required|date',
            'nama_suami' => 'required|string|max:255',
            'nik_suami' => 'required|string|size:16',
            'ttl_suami' => 'required|string|max:255',
            'nama_istri' => 'required|string|max:255',
            'nik_istri' => 'required|string|size:16',
            'ttl_istri' => 'required|string|max:255',
            'nomor_akta_nikah' => 'required|string|max:255|unique:laporan_pernikahan,nomor_akta_nikah',
            'id_kecamatan' => 'required|exists:kecamatan,id_kecamatan',
            'description' => 'nullable|string',
        ]);

        $report = LaporanPernikahan::create([
            'tanggal_perkawinan' => $request->tanggal_perkawinan,
            'nama_suami' => $request->nama_suami,
            'nik_suami' => $request->nik_suami,
            'ttl_suami' => $request->ttl_suami,
            'nama_istri' => $request->nama_istri,
            'nik_istri' => $request->nik_istri,
            'ttl_istri' => $request->ttl_istri,
            'nomor_akta_nikah' => $request->nomor_akta_nikah,
            'id_kecamatan' => $request->id_kecamatan,
            'status_validasi' => 'pending',
            'created_by' => Auth::id(),
        ]);

        AktivitasLog::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Membuat laporan pernikahan baru: ' . $report->nomor_akta_nikah,
            'ip_address' => $request->ip()
        ]);

        return redirect()->route('marriage-reports.index')->with('success', 'Laporan pernikahan berhasil dibuat.');
    }

    public function show($id)
    {
        $report = LaporanPernikahan::with(['kecamatan', 'creator', 'validator', 'updater'])->findOrFail($id);
        return view('marriage_reports.show', compact('report'));
    }

    public function edit($id)
    {
        $report = LaporanPernikahan::findOrFail($id);

        if (Auth::user()->isOperatorStaff() && $report->created_by !== Auth::id()) {
            return redirect()->route('marriage-reports.index')->with('error', 'Anda tidak memiliki wewenang untuk mengubah laporan ini.');
        }

        $kecamatans = Kecamatan::all();
        return view('marriage_reports.edit', compact('report', 'kecamatans'));
    }

    public function update(Request $request, $id)
    {
        $report = LaporanPernikahan::findOrFail($id);

        if (Auth::user()->isOperatorStaff() && $report->created_by !== Auth::id()) {
            return redirect()->route('marriage-reports.index')->with('error', 'Anda tidak memiliki wewenang untuk mengubah laporan ini.');
        }

        $request->validate([
            'tanggal_perkawinan' => 'required|date',
            'nama_suami' => 'required|string|max:255',
            'nik_suami' => 'required|string|size:16',
            'ttl_suami' => 'required|string|max:255',
            'nama_istri' => 'required|string|max:255',
            'nik_istri' => 'required|string|size:16',
            'ttl_istri' => 'required|string|max:255',
            'nomor_akta_nikah' => 'required|string|max:255|unique:laporan_pernikahan,nomor_akta_nikah,' . $id . ',id_laporan',
            'id_kecamatan' => 'required|exists:kecamatan,id_kecamatan',
            'description' => 'nullable|string',
        ]);

        $report->update([
            'tanggal_perkawinan' => $request->tanggal_perkawinan,
            'nama_suami' => $request->nama_suami,
            'nik_suami' => $request->nik_suami,
            'ttl_suami' => $request->ttl_suami,
            'nama_istri' => $request->nama_istri,
            'nik_istri' => $request->nik_istri,
            'ttl_istri' => $request->ttl_istri,
            'nomor_akta_nikah' => $request->nomor_akta_nikah,
            'id_kecamatan' => $request->id_kecamatan,
            'updated_by' => Auth::id(),
        ]);

        AktivitasLog::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Mengubah laporan pernikahan: ' . $report->nomor_akta_nikah,
            'ip_address' => $request->ip()
        ]);

        return redirect()->route('marriage-reports.index')->with('success', 'Laporan pernikahan berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $report = LaporanPernikahan::findOrFail($id);

        if (Auth::user()->isOperatorStaff() && $report->created_by !== Auth::id()) {
            return redirect()->route('marriage-reports.index')->with('error', 'Anda tidak memiliki wewenang untuk menghapus laporan ini.');
        }

        $nomorAkta = $report->nomor_akta_nikah;
        $report->delete();

        AktivitasLog::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Menghapus laporan pernikahan: ' . $nomorAkta,
            'ip_address' => $request->ip()
        ]);

        return redirect()->route('marriage-reports.index')->with('success', 'Laporan pernikahan berhasil dihapus.');
    }

    public function validateReport(Request $request, $id)
    {
        $report = LaporanPernikahan::findOrFail($id);

        $request->validate([
            'status_validasi' => 'required|in:verified,rejected',
        ]);

        $report->update([
            'status_validasi' => $request->status_validasi,
            'validated_by' => Auth::id(),
            'validated_at' => now(),
        ]);

        AktivitasLog::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Validasi laporan (' . $request->status_validasi . '): ' . $report->nomor_akta_nikah,
            'ip_address' => $request->ip()
        ]);

        return redirect()->route('marriage-reports.show', $id)->with('success', 'Laporan pernikahan berhasil divalidasi dengan status: ' . strtoupper($request->status_validasi));
    }

    public function export(Request $request)
    {
        $query = LaporanPernikahan::with('kecamatan');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nomor_akta_nikah', 'like', "%{$search}%")
                  ->orWhere('nama_suami', 'like', "%{$search}%")
                  ->orWhere('nama_istri', 'like', "%{$search}%");
            });
        }
        if ($request->filled('id_kecamatan')) {
            $query->where('id_kecamatan', $request->id_kecamatan);
        }
        if ($request->filled('status_validasi')) {
            $query->where('status_validasi', $request->status_validasi);
        }

        $reports = $query->get();

        $fileName = 'laporan_pernikahan_' . date('Ymd_His') . '.csv';
        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array(
            'ID Laporan', 'Nomor Akta Nikah', 'Tanggal Perkawinan', 'Kecamatan',
            'Nama Suami', 'NIK Suami', 'TTL Suami',
            'Nama Istri', 'NIK Istri', 'TTL Istri',
            'Status Validasi', 'Diinput Oleh'
        );

        $callback = function() use($reports, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($reports as $report) {
                fputcsv($file, array(
                    $report->id_laporan,
                    $report->nomor_akta_nikah,
                    $report->tanggal_perkawinan->format('Y-m-d'),
                    $report->kecamatan->nama_kecamatan,
                    $report->nama_suami,
                    $report->nik_suami,
                    $report->ttl_suami,
                    $report->nama_istri,
                    $report->nik_istri,
                    $report->ttl_istri,
                    strtoupper($report->status_validasi),
                    $report->creator ? $report->creator->nama : 'System'
                ));
            }

            fclose($file);
        };

        AktivitasLog::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Mengekspor data laporan pernikahan ke CSV',
            'ip_address' => $request->ip()
        ]);

        return response()->stream($callback, 200, $headers);
    }
}
