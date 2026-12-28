<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\Pengajuan;
use App\Models\Posisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengajuanApprovalAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function employee(): array
    {
        $user = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);

        $posisi = Posisi::create([
            'nama_posisi' => 'Posisi Uji Pengajuan',
            'is_active' => true,
        ]);

        $karyawan = Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'NIK-PENGAJUAN-TEST',
            'nama_lengkap' => $user->name,
            'posisi_id' => $posisi->id,
        ]);

        return [$user, $karyawan];
    }

    private function pendingPengajuan(string $karyawanId): Pengajuan
    {
        return Pengajuan::create([
            'karyawan_id' => $karyawanId,
            'jenis' => 'izin',
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDay()->toDateString(),
            'alasan' => 'Pengajuan untuk pengujian persetujuan HR',
            'status' => 'menunggu',
        ]);
    }

    public function test_hr_can_approve_pending_pengajuan_and_record_approver(): void
    {
        [, $karyawan] = $this->employee();
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);
        $pengajuan = $this->pendingPengajuan($karyawan->id);

        $this->actingAs($hr)
            ->post(route('hr.pengajuan.approve', $pengajuan->id), [
                'catatan_hr' => 'Disetujui oleh HR',
            ])
            ->assertRedirect(route('hr.pengajuan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'disetujui',
            'catatan_hr' => 'Disetujui oleh HR',
            'approved_by' => $hr->id,
        ]);

        $this->assertNotNull($pengajuan->fresh()->approved_at);
    }

    public function test_hr_can_reject_pending_pengajuan_with_valid_reason(): void
    {
        [, $karyawan] = $this->employee();
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);
        $pengajuan = $this->pendingPengajuan($karyawan->id);

        $this->actingAs($hr)
            ->post(route('hr.pengajuan.reject', $pengajuan->id), [
                'catatan_hr' => 'Dokumen pendukung belum lengkap',
            ])
            ->assertRedirect(route('hr.pengajuan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'ditolak',
            'catatan_hr' => 'Dokumen pendukung belum lengkap',
            'approved_by' => $hr->id,
        ]);

        $this->assertNotNull($pengajuan->fresh()->approved_at);
    }

    public function test_hr_cannot_reject_pengajuan_without_a_valid_reason(): void
    {
        [, $karyawan] = $this->employee();
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);
        $pengajuan = $this->pendingPengajuan($karyawan->id);

        $this->actingAs($hr)
            ->from(route('hr.pengajuan.show', $pengajuan->id))
            ->post(route('hr.pengajuan.reject', $pengajuan->id), [
                'catatan_hr' => 'No',
            ])
            ->assertSessionHasErrors('catatan_hr');

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'menunggu',
            'approved_by' => null,
            'approved_at' => null,
        ]);
    }

    public function test_hr_cannot_process_pengajuan_more_than_once(): void
    {
        [, $karyawan] = $this->employee();
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);
        $pengajuan = $this->pendingPengajuan($karyawan->id);

        $this->actingAs($hr)
            ->post(route('hr.pengajuan.approve', $pengajuan->id))
            ->assertRedirect(route('hr.pengajuan.index'));

        $approvedAt = $pengajuan->fresh()->approved_at;
        $this->assertSame('disetujui', $pengajuan->fresh()->status);

        $this->actingAs($hr)
            ->from(route('hr.pengajuan.index'))
            ->post(route('hr.pengajuan.reject', $pengajuan->id), [
                'catatan_hr' => 'Mencoba mengubah keputusan',
            ])
            ->assertRedirect(route('hr.pengajuan.index'))
            ->assertSessionHas('error');

        $this->assertSame('disetujui', $pengajuan->fresh()->status);
        $this->assertSame($hr->id, $pengajuan->fresh()->approved_by);
        $this->assertEquals($approvedAt, $pengajuan->fresh()->approved_at);
    }

    public function test_super_admin_cannot_approve_or_reject_pengajuan(): void
    {
        [, $karyawan] = $this->employee();
        $admin = User::factory()->create([
            'role' => 'admin',
            'must_change_password' => false,
        ]);
        $pengajuan = $this->pendingPengajuan($karyawan->id);

        $this->actingAs($admin)
            ->post(route('hr.pengajuan.approve', $pengajuan->id))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('hr.pengajuan.reject', $pengajuan->id), [
                'catatan_hr' => 'Tidak berwenang',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'menunggu',
            'approved_by' => null,
            'approved_at' => null,
        ]);
    }

    public function test_pengurus_cannot_approve_or_reject_pengajuan(): void
    {
        [, $karyawan] = $this->employee();
        $pengurus = User::factory()->create([
            'role' => 'pengurus',
            'must_change_password' => false,
        ]);
        $pengajuan = $this->pendingPengajuan($karyawan->id);

        $this->actingAs($pengurus)
            ->post(route('hr.pengajuan.approve', $pengajuan->id))
            ->assertForbidden();

        $this->actingAs($pengurus)
            ->post(route('hr.pengajuan.reject', $pengajuan->id), [
                'catatan_hr' => 'Tidak berwenang',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'menunggu',
            'approved_by' => null,
            'approved_at' => null,
        ]);
    }

    public function test_non_hr_cannot_approve_or_reject_pengajuan(): void
    {
        [, $karyawan] = $this->employee();
        $pengajuan = $this->pendingPengajuan($karyawan->id);
        $employee = $karyawan->user;

        $this->actingAs($employee)
            ->post(route('hr.pengajuan.approve', $pengajuan->id))
            ->assertForbidden();

        $this->actingAs($employee)
            ->post(route('hr.pengajuan.reject', $pengajuan->id), [
                'catatan_hr' => 'Alasan penolakan tidak sah',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'menunggu',
            'approved_by' => null,
            'approved_at' => null,
        ]);
    }
}
