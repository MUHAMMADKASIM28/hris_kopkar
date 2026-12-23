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
}
