<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountPasswordSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'must_change_password' => false,
        ]);
    }

    public function test_admin_cannot_create_employee_account_with_unconfirmed_password(): void
    {
        $admin = $this->admin();
        $employee = Karyawan::create([
            'nik' => 'EMP-NEW-001',
            'nama_lengkap' => 'Pegawai Baru',
            'email' => 'pegawai.baru@example.test',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'karyawan_id' => $employee->id,
                'email' => 'pegawai.baru@example.test',
                'password' => 'UniqueStart88',
            ])
            ->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 1);
        $this->assertNull($employee->fresh()->user_id);
    }

    public function test_admin_cannot_reset_employee_password_without_confirmation(): void
    {
        $admin = $this->admin();
        $employeeUser = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);
        $employee = Karyawan::create([
            'user_id' => $employeeUser->id,
            'nik' => 'EMP-RESET-001',
            'nama_lengkap' => 'Pegawai Reset',
            'email' => $employeeUser->email,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.users.reset-password', $employeeUser->id), [
                'password' => 'ChangedPass88',
            ])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $employeeUser->fresh()->password));
        $this->assertFalse($employeeUser->fresh()->must_change_password);
        $this->assertNotNull($employee);
    }

    public function test_admin_cannot_create_system_account_with_unconfirmed_password(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.users.system.store'), [
                'name' => 'HR Manager',
                'email' => 'hr.new@example.test',
                'password' => 'UniqueStart88',
                'role' => 'hr',
            ])
            ->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_new_system_account_must_change_its_initial_password(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.users.system.store'), [
                'name' => 'HR Manager',
                'email' => 'hr.new@example.test',
                'password' => 'UniqueStart88',
                'password_confirmation' => 'UniqueStart88',
                'role' => 'hr',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $account = User::where('email', 'hr.new@example.test')->firstOrFail();
        $this->assertTrue($account->must_change_password);
    }

    public function test_hr_cannot_change_employee_password_without_confirmation(): void
    {
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);
        $employee = Karyawan::create([
            'user_id' => $employeeUser->id,
            'nik' => 'EMP-HR-UPDATE-001',
            'nik_ktp' => 'KTP-HR-UPDATE-001',
            'nama_lengkap' => 'Pegawai Update',
            'email' => $employeeUser->email,
            'jenis_kelamin' => 'L',
            'status_karyawan' => 'OS',
            'tipe_jabatan' => 'Pengurus',
            'direktorat' => 'Ketua',
        ]);

        $this->actingAs($hr)
            ->put(route('hr.karyawan.update', $employee->id), [
                'nik' => $employee->nik,
                'nik_ktp' => $employee->nik_ktp,
                'email' => $employeeUser->email,
                'nama_lengkap' => $employee->nama_lengkap,
                'jenis_kelamin' => 'L',
                'status_karyawan' => 'OS',
                'tipe_jabatan' => 'Pengurus',
                'direktorat' => 'Ketua',
                'password' => 'ChangedPass88',
            ])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $employeeUser->fresh()->password));
    }

    public function test_hr_attendance_filter_accepts_uuid_unit_work_id(): void
    {
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);
        $unit = UnitKerja::create([
            'nama_unit' => 'Unit UUID Test',
            'radius_toleransi' => 50,
            'is_active' => true,
        ]);

        $this->actingAs($hr)
            ->get(route('hr.absensi.index', ['unit_kerja_id' => $unit->id]))
            ->assertOk();
    }

    public function test_hr_cannot_set_employee_account_link_or_active_state_during_creation(): void
    {
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);
        $unrelatedUser = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);

        $payload = [
            'email' => 'employee.whitelist@example.test',
            'password' => 'UniqueStart88',
            'password_confirmation' => 'UniqueStart88',
            'nik' => 'EMP-WHITELIST-001',
            'nik_ktp' => 'KTP-WHITELIST-001',
            'nama_lengkap' => 'Pegawai Whitelist',
            'jenis_kelamin' => 'L',
            'status_karyawan' => 'OS',
            'tipe_jabatan' => 'Pengurus',
            'direktorat' => 'Ketua',
            'user_id' => $unrelatedUser->id,
            'is_active' => false,
        ];

        $this->actingAs($hr)
            ->post(route('hr.karyawan.store'), $payload)
            ->assertRedirect(route('hr.karyawan.index'));

        $employee = Karyawan::where('nik', 'EMP-WHITELIST-001')->firstOrFail();
        $this->assertNotSame($unrelatedUser->id, $employee->user_id);
        $this->assertTrue($employee->is_active);
    }

    public function test_hr_cannot_reassign_employee_account_or_change_active_state_by_tampering_with_update_payload(): void
    {
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);
        $unrelatedUser = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);
        $employee = Karyawan::create([
            'user_id' => $employeeUser->id,
            'is_active' => true,
            'nik' => 'EMP-WHITELIST-UPDATE-001',
            'nik_ktp' => 'KTP-WHITELIST-UPDATE-001',
            'nama_lengkap' => 'Pegawai Whitelist Update',
            'email' => $employeeUser->email,
            'jenis_kelamin' => 'L',
            'status_karyawan' => 'OS',
            'tipe_jabatan' => 'Pengurus',
            'direktorat' => 'Ketua',
        ]);

        $this->actingAs($hr)
            ->put(route('hr.karyawan.update', $employee->id), [
                'nik' => $employee->nik,
                'nik_ktp' => $employee->nik_ktp,
                'email' => $employeeUser->email,
                'nama_lengkap' => $employee->nama_lengkap,
                'jenis_kelamin' => 'L',
                'status_karyawan' => 'OS',
                'tipe_jabatan' => 'Pengurus',
                'direktorat' => 'Ketua',
                'user_id' => $unrelatedUser->id,
                'is_active' => false,
            ])
            ->assertRedirect(route('hr.karyawan.index'));

        $this->assertSame($employeeUser->id, $employee->fresh()->user_id);
        $this->assertTrue($employee->fresh()->is_active);
    }

}
