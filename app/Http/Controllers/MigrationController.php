<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaporanPernikahan;
use App\Models\Kecamatan;
use App\Models\MigrasiLog;
use App\Models\AktivitasLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MigrationController extends Controller
{
    public function index()
    {
        $logs = MigrasiLog::with('uploader')->orderBy('created_at', 'desc')->paginate(10);
        return view('migration.index', compact('logs'));
    }

    public function preview(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('csv_file');
        $filePath = $file->getRealPath();
        $fileName = $file->getClientOriginalName();

        $rows = [];
        if (($handle = fopen($filePath, "r")) !== FALSE) {
            $header = fgetcsv($handle, 1000, ",");
            
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if (count($data) >= 9) {
                    $rows[] = [
                        'tanggal_perkawinan' => trim($data[0]),
                        'nama_suami' => trim($data[1]),
                        'nik_suami' => trim($data[2]),
                        'ttl_suami' => trim($data[3]),
                        'nama_istri' => trim($data[4]),
                        'nik_istri' => trim($data[5]),
                        'ttl_istri' => trim($data[6]),
                        'nomor_akta_nikah' => trim($data[7]),
                        'nama_kecamatan' => trim($data[8]),
                    ];
                }
            }
            fclose($handle);
        }

        $previewData = [];
        $duplicateAktaInFile = [];
        $duplicateNikHusbandInFile = [];
        $duplicateNikWifeInFile = [];

        foreach ($rows as $r) {
            $duplicateAktaInFile[$r['nomor_akta_nikah']] = ($duplicateAktaInFile[$r['nomor_akta_nikah']] ?? 0) + 1;
            $duplicateNikHusbandInFile[$r['nik_suami']] = ($duplicateNikHusbandInFile[$r['nik_suami']] ?? 0) + 1;
            $duplicateNikWifeInFile[$r['nik_istri']] = ($duplicateNikWifeInFile[$r['nik_istri']] ?? 0) + 1;
        }

        $existingAktas = LaporanPernikahan::pluck('nomor_akta_nikah')->toArray();
        $existingNikSuami = LaporanPernikahan::pluck('nik_suami')->toArray();
        $existingNikIstri = LaporanPernikahan::pluck('nik_istri')->toArray();
        $kecamatanList = Kecamatan::pluck('id_kecamatan', 'nama_kecamatan')->toArray();

        foreach ($rows as $row) {
            $errors = [];
            $isDuplicate = false;

            if (empty($row['nomor_akta_nikah']) || empty($row['nama_suami']) || empty($row['nama_istri'])) {
                $errors[] = 'Data nama/nomor akta tidak boleh kosong';
            }
            if (strlen($row['nik_suami']) !== 16 || strlen($row['nik_istri']) !== 16) {
                $errors[] = 'Format NIK harus 16 digit';
            }
            
            $d = \DateTime::createFromFormat('Y-m-d', $row['tanggal_perkawinan']);
            if (!$d || $d->format('Y-m-d') !== $row['tanggal_perkawinan']) {
                $errors[] = 'Format tanggal perkawinan tidak valid (harus YYYY-MM-DD)';
            }

            $kecKey = strtolower($row['nama_kecamatan']);
            $matchedKecId = null;
            foreach ($kecamatanList as $name => $id) {
                if (strtolower($name) === $kecKey) {
                    $matchedKecId = $id;
                    break;
                }
            }
            if (!$matchedKecId) {
                $errors[] = "Kecamatan '{$row['nama_kecamatan']}' tidak terdaftar";
            }

            if (in_array($row['nomor_akta_nikah'], $existingAktas)) {
                $errors[] = 'Nomor Akta sudah terdaftar di database';
                $isDuplicate = true;
            }
            if (in_array($row['nik_suami'], $existingNikSuami)) {
                $errors[] = 'NIK Suami sudah terdaftar di database';
                $isDuplicate = true;
            }
            if (in_array($row['nik_istri'], $existingNikIstri)) {
                $errors[] = 'NIK Istri sudah terdaftar di database';
                $isDuplicate = true;
            }

            if (($duplicateAktaInFile[$row['nomor_akta_nikah']] ?? 0) > 1) {
                $errors[] = 'Duplikat Nomor Akta di dalam file CSV';
                $isDuplicate = true;
            }
            if (($duplicateNikHusbandInFile[$row['nik_suami']] ?? 0) > 1) {
                $errors[] = 'Duplikat NIK Suami di dalam file CSV';
                $isDuplicate = true;
            }
            if (($duplicateNikWifeInFile[$row['nik_istri']] ?? 0) > 1) {
                $errors[] = 'Duplikat NIK Istri di dalam file CSV';
                $isDuplicate = true;
            }

            $previewData[] = [
                'row' => $row,
                'id_kecamatan' => $matchedKecId,
                'errors' => $errors,
                'is_valid' => count($errors) === 0,
                'is_duplicate' => $isDuplicate,
            ];
        }

        session([
            'temp_import_data' => $previewData,
            'temp_file_name' => $fileName
        ]);

        return view('migration.preview', compact('previewData', 'fileName'));
    }

    public function import(Request $request)
    {
        $previewData = session('temp_import_data');
        $fileName = session('temp_file_name');

        if (!$previewData) {
            return redirect()->route('migration.index')->with('error', 'Tidak ada data untuk diimport.');
        }

        $successCount = 0;
        $failCount = 0;
        $duplicateCount = 0;

        DB::beginTransaction();
        try {
            foreach ($previewData as $item) {
                if ($item['is_duplicate']) {
                    $duplicateCount++;
                    continue;
                }

                if (!$item['is_valid']) {
                    $failCount++;
                    continue;
                }

                LaporanPernikahan::create([
                    'tanggal_perkawinan' => $item['row']['tanggal_perkawinan'],
                    'nama_suami' => $item['row']['nama_suami'],
                    'nik_suami' => $item['row']['nik_suami'],
                    'ttl_suami' => $item['row']['ttl_suami'],
                    'nama_istri' => $item['row']['nama_istri'],
                    'nik_istri' => $item['row']['nik_istri'],
                    'ttl_istri' => $item['row']['ttl_istri'],
                    'nomor_akta_nikah' => $item['row']['nomor_akta_nikah'],
                    'id_kecamatan' => $item['id_kecamatan'],
                    'status_validasi' => 'pending',
                    'created_by' => Auth::id(),
                ]);

                $successCount++;
            }

            MigrasiLog::create([
                'file_name' => $fileName,
                'success_count' => $successCount,
                'fail_count' => $failCount,
                'duplicate_count' => $duplicateCount,
                'created_by' => Auth::id(),
            ]);

            AktivitasLog::create([
                'user_id' => Auth::id(),
                'aktivitas' => "Migrasi CSV massal '{$fileName}' (Sukses: {$successCount}, Gagal: {$failCount}, Duplikat: {$duplicateCount})",
                'ip_address' => $request->ip()
            ]);

            DB::commit();

            session()->forget(['temp_import_data', 'temp_file_name']);

            return redirect()->route('migration.index')->with('success', "Proses import massal selesai. Sukses: {$successCount}, Gagal: {$failCount}, Duplikat: {$duplicateCount}");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('migration.index')->with('error', 'Terjadi kesalahan sistem saat menyimpan data: ' . $e->getMessage());
        }
    }
}
