<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\Pengajuan;
use App\Models\Posisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeDataAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function employee(string $suffix): array
    {
        $user = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);

        $posisi = Posisi::create([
            'nama_posisi' => 'Posisi Uji ' . $suffix,
            'is_active' => true,
        ]);

        $karyawan = Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'NIK-' . $suffix,
            'nama_lengkap' => $user->name,
            'posisi_id' => $posisi->id,
        ]);

        return [$user, $karyawan];
    }

    private function pengajuan(string $karyawanId): Pengajuan
    {
        return Pengajuan::create([
            'karyawan_id' => $karyawanId,
            'jenis' => 'izin',
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDay()->toDateString(),
            'alasan' => 'Pengajuan untuk pengujian otorisasi',
            'status' => 'menunggu',
        ]);
    }

    public function test_employee_cannot_view_another_employees_pengajuan_detail(): void
    {
        [, $owner] = $this->employee('OWNER');
        [$otherUser] = $this->employee('OTHER');
        $pengajuan = $this->pengajuan($owner->id);

        $this->actingAs($otherUser)
            ->get(route('karyawan.pengajuan.show', $pengajuan->id))
            ->assertNotFound();
    }

    public function test_employee_cannot_cancel_another_employees_pengajuan(): void
    {
        [, $owner] = $this->employee('OWNER');
        [$otherUser] = $this->employee('OTHER');
        $pengajuan = $this->pengajuan($owner->id);

        $this->actingAs($otherUser)
            ->delete(route('karyawan.pengajuan.destroy', $pengajuan->id))
            ->assertNotFound();

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'karyawan_id' => $owner->id,
            'status' => 'menunggu',
            'deleted_at' => null,
        ]);
    }
    public function test_employee_can_cancel_their_own_pending_pengajuan(): void
    {
        [$user, $owner] = $this->employee('CANCEL-OWNER');
        $pengajuan = $this->pengajuan($owner->id);

        $this->actingAs($user)
            ->delete(route('karyawan.pengajuan.destroy', $pengajuan->id))
            ->assertRedirect(route('karyawan.pengajuan.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('pengajuans', [
            'id' => $pengajuan->id,
            'karyawan_id' => $owner->id,
        ]);
    }

    public function test_employee_cannot_cancel_pengajuan_already_processed_by_hr(): void
    {
        [$user, $owner] = $this->employee('CANCEL-PROCESSED');
        $pengajuan = $this->pengajuan($owner->id);
        $pengajuan->update(['status' => 'disetujui']);

        $this->actingAs($user)
            ->from(route('karyawan.pengajuan.index'))
            ->delete(route('karyawan.pengajuan.destroy', $pengajuan->id))
            ->assertRedirect(route('karyawan.pengajuan.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'karyawan_id' => $owner->id,
            'status' => 'disetujui',
            'deleted_at' => null,
        ]);
    }

    public function test_employee_without_linked_employee_record_cannot_access_pengajuan_routes(): void
    {
        $user = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);

        $this->actingAs($user)
            ->get(route('karyawan.pengajuan.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('karyawan.pengajuan.create'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('karyawan.pengajuan.store'), [
                'jenis' => 'izin',
                'tanggal_mulai' => now()->addDay()->toDateString(),
                'tanggal_selesai' => now()->addDay()->toDateString(),
                'alasan' => 'Alasan pengajuan untuk pengujian',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('pengajuans', 0);
    }


}
