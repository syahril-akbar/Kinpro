<?php

namespace Tests\Feature;

use App\Models\Izin;
use App\Models\Pegawai;
use App\Models\PengajuanAbsen;
use App\Models\Report;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin Dashboard',
            'email' => 'admin_dash@test.com',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertSee('Presensi &amp; Disiplin', false);
        $response->assertDontSee('Presensi &amp; Disiplin Hari Ini', false);
        $response->assertSee('0 Tercatat');
        $response->assertSee('Lupa Presensi');
        $response->assertSee('0 Laporan');
        $response->assertSee('0 Pengajuan');
        $response->assertDontSee('Hadir Tepat Waktu');
        $response->assertDontSee('93.9% Hadir');
        $response->assertDontSee('28 Orang');
    }

    public function test_admin_dashboard_presence_chart_reads_total_overall_records(): void
    {
        $admin = User::create([
            'name' => 'Admin Query',
            'email' => 'admin_query@test.com',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        $unit = UnitKerja::create([
            'kode' => 'QRY',
            'nama' => 'Unit Query',
        ]);

        $pegawai = Pegawai::create([
            'nip' => '199001012020011002',
            'nama' => 'Pegawai Query',
            'jabatan' => 'Staf',
            'unit_kerja_id' => $unit->id,
        ]);

        $pastDate = now()->subDays(10)->toDateString();

        Report::create([
            'pegawai_id' => $pegawai->id,
            'tgl_mulai_dinas' => $pastDate,
            'tgl_selesai_dinas' => $pastDate,
            'status' => 'submitted',
        ]);

        Izin::create([
            'pegawai_id' => $pegawai->id,
            'jenis_izin' => 'cuti_tahunan',
            'tanggal_mulai' => $pastDate,
            'tanggal_selesai' => $pastDate,
            'keterangan' => 'Cuti',
            'status' => 'pending',
        ]);

        PengajuanAbsen::create([
            'pegawai_id' => $pegawai->id,
            'jenis_absen' => 'Lupa Absen Masuk',
            'alasan' => 'Terlewat',
            'tanggal_lupa' => $pastDate,
            'tanggal_absen' => $pastDate,
            'status' => 'approved',
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('3 Tercatat');
        $response->assertSee('1 Laporan');
        $response->assertSee('1 Pengajuan');
        $response->assertDontSee('Di Kantor');
    }

    public function test_pegawai_can_view_pegawai_dashboard(): void
    {
        $user = User::create([
            'name' => 'Pegawai Dashboard',
            'email' => 'pegawai_dash@test.com',
            'role' => 'pegawai',
            'password' => bcrypt('password'),
        ]);

        $unit = UnitKerja::create([
            'kode' => 'TST',
            'nama' => 'Test Unit',
        ]);

        Pegawai::create([
            'user_id' => $user->id,
            'nip' => '123456789012345678',
            'nama' => 'Pegawai Dashboard',
            'jabatan' => 'Staff',
            'pangkat_gol' => 'III/a',
            'unit_kerja_id' => $unit->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Halo, Pegawai Dashboard');
        $response->assertSee('Layanan Mandiri Terpadu');
        $response->assertSee('Presensi &amp; Disiplin', false);
        $response->assertDontSee('Presensi &amp; Disiplin Hari Ini', false);
        $response->assertSee('0 Tercatat');
        $response->assertSee('Lupa Presensi');
        $response->assertDontSee('Hadir Tepat Waktu');
        $response->assertDontSee('93.9% Hadir');
        $response->assertDontSee('28 Hari');
    }

    public function test_admin_can_view_pegawai_detail_page(): void
    {
        $admin = User::create([
            'name' => 'Admin Detail',
            'email' => 'admin_detail@test.com',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        $unit = UnitKerja::create([
            'kode' => 'DTL',
            'nama' => 'Unit Detail',
        ]);

        $pegawai = Pegawai::create([
            'nip' => '199001012020011001',
            'nama' => 'Pegawai Detail',
            'jabatan' => 'Analis Kepegawaian',
            'pangkat_gol' => 'III/b',
            'unit_kerja_id' => $unit->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pegawai.show', $pegawai));

        $response->assertStatus(200);
        $response->assertSee('Detail Pegawai');
        $response->assertSee('Pegawai Detail');
        $response->assertSee('199001012020011001');
    }
}
