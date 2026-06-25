<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Kecamatan;
use App\Models\LaporanPernikahan;
use App\Models\MigrasiLog;
use App\Models\AktivitasLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SistemPernikahanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;
    private Kecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama' => 'Super Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'SuperAdmin',
        ]);

        $this->staff = User::create([
            'nama' => 'Staff Operator',
            'email' => 'staff@test.com',
            'password' => bcrypt('password123'),
            'role' => 'OperatorStaff',
        ]);

        $this->kecamatan = Kecamatan::create([
            'nama_kecamatan' => 'Menteng',
        ]);
    }

    public function test_unauthenticated_users_are_redirected(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/');

        $response2 = $this->get('/marriage-reports');
        $response2->assertRedirect('/');
    }

    public function test_staff_cannot_access_admin_pages(): void
    {
        $response = $this->actingAs($this->staff)->get('/users');
        $response->assertRedirect('/dashboard');
        $response->assertSessionHas('error');

        $response2 = $this->actingAs($this->staff)->get('/migration');
        $response2->assertRedirect('/dashboard');
    }

    public function test_admin_can_access_admin_pages(): void
    {
        $response = $this->actingAs($this->admin)->get('/users');
        $response->assertStatus(200);

        $response2 = $this->actingAs($this->admin)->get('/migration');
        $response2->assertStatus(200);
    }

    public function test_marriage_report_crud_and_jurisdiction(): void
    {
        $response = $this->actingAs($this->staff)->post('/marriage-reports', [
            'tanggal_perkawinan' => '2026-06-25',
            'nama_suami' => 'Husband Name',
            'nik_suami' => '1234567890123456',
            'ttl_suami' => 'Jakarta, 01-01-1990',
            'nama_istri' => 'Wife Name',
            'nik_istri' => '6543210987654321',
            'ttl_istri' => 'Jakarta, 01-01-1992',
            'nomor_akta_nikah' => 'AKTA/01/2026',
            'id_kecamatan' => $this->kecamatan->id_kecamatan,
        ]);

        $response->assertRedirect('/marriage-reports');
        $this->assertDatabaseHas('laporan_pernikahan', [
            'nomor_akta_nikah' => 'AKTA/01/2026',
            'created_by' => $this->staff->id,
            'status_validasi' => 'pending',
        ]);

        $report = LaporanPernikahan::where('nomor_akta_nikah', 'AKTA/01/2026')->first();

        $responseEdit = $this->actingAs($this->staff)->put('/marriage-reports/' . $report->id_laporan, [
            'tanggal_perkawinan' => '2026-06-25',
            'nama_suami' => 'Husband Name Updated',
            'nik_suami' => '1234567890123456',
            'ttl_suami' => 'Jakarta, 01-01-1990',
            'nama_istri' => 'Wife Name',
            'nik_istri' => '6543210987654321',
            'ttl_istri' => 'Jakarta, 01-01-1992',
            'nomor_akta_nikah' => 'AKTA/01/2026',
            'id_kecamatan' => $this->kecamatan->id_kecamatan,
        ]);
        $responseEdit->assertRedirect('/marriage-reports');
        $this->assertEquals('Husband Name Updated', $report->fresh()->nama_suami);

        $anotherStaff = User::create([
            'nama' => 'Staff 2',
            'email' => 'staff2@test.com',
            'password' => bcrypt('password'),
            'role' => 'OperatorStaff',
        ]);
        $responseBlock = $this->actingAs($anotherStaff)->put('/marriage-reports/' . $report->id_laporan, [
            'tanggal_perkawinan' => '2026-06-25',
            'nama_suami' => 'Tries to Hack',
            'nik_suami' => '1234567890123456',
            'ttl_suami' => 'Jakarta, 01-01-1990',
            'nama_istri' => 'Wife Name',
            'nik_istri' => '6543210987654321',
            'ttl_istri' => 'Jakarta, 01-01-1992',
            'nomor_akta_nikah' => 'AKTA/01/2026',
            'id_kecamatan' => $this->kecamatan->id_kecamatan,
        ]);
        $responseBlock->assertRedirect('/marriage-reports');
        $responseBlock->assertSessionHas('error');
        $this->assertEquals('Husband Name Updated', $report->fresh()->nama_suami);

        $responseValidate = $this->actingAs($this->admin)->post('/marriage-reports/' . $report->id_laporan . '/validate', [
            'status_validasi' => 'verified',
        ]);
        $responseValidate->assertRedirect('/marriage-reports/' . $report->id_laporan);
        $this->assertEquals('verified', $report->fresh()->status_validasi);
        $this->assertEquals($this->admin->id, $report->fresh()->validated_by);
    }

    public function test_csv_import_flow(): void
    {
        $csvContent = "tanggal_perkawinan,nama_suami,nik_suami,ttl_suami,nama_istri,nik_istri,ttl_istri,nomor_akta_nikah,nama_kecamatan\n"
                    . "2026-06-25,Budi,1234567890123456,Jakarta 1990,Siti,6543210987654321,Bandung 1992,AKTA-CSV-01,Menteng\n"
                    . "2026-06-26,Andi,2234567890123456,Jakarta 1991,Rina,7543210987654321,Bandung 1993,AKTA-CSV-02,Menteng\n";

        $file = UploadedFile::fake()->createWithContent('import.csv', $csvContent);

        $responsePreview = $this->actingAs($this->admin)->post('/migration/preview', [
            'csv_file' => $file,
        ]);

        $responsePreview->assertStatus(200);
        $responsePreview->assertViewHas('previewData');
        $this->assertTrue(session()->has('temp_import_data'));

        $responseImport = $this->actingAs($this->admin)->post('/migration/import');
        $responseImport->assertRedirect('/migration');

        $this->assertDatabaseHas('laporan_pernikahan', [
            'nomor_akta_nikah' => 'AKTA-CSV-01',
            'nama_suami' => 'Budi',
        ]);

        $this->assertDatabaseHas('laporan_pernikahan', [
            'nomor_akta_nikah' => 'AKTA-CSV-02',
            'nama_suami' => 'Andi',
        ]);

        $this->assertDatabaseHas('migrasi_logs', [
            'file_name' => 'import.csv',
            'success_count' => 2,
        ]);
    }
}
