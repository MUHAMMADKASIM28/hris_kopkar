<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeAccountCreationSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function validEmployeePayload(): array
    {
        return [
            'email' => 'new.employee@example.test',
            'nik' => 'EMP-SEC-001',
            'nik_ktp' => 'KTP-SEC-001',
            'nama_lengkap' => 'Pegawai Uji',
            'jenis_kelamin' => 'L',
            'status_karyawan' => 'OS',
            'tipe_jabatan' => 'Pengurus',
            'direktorat' => 'Ketua',
        ];
    }

    public function test_hr_cannot_create_employee_account_without_an_initial_password(): void
    {
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);

        $this->actingAs($hr)
            ->post(route('hr.karyawan.store'), $this->validEmployeePayload())
            ->assertSessionHasErrors('password');

        $this->assertDatabaseCount('karyawans', 0);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_hr_cannot_create_employee_account_with_unconfirmed_initial_password(): void
    {
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);

        $payload = $this->validEmployeePayload();
        $payload['password'] = 'UniqueStart88';

        $this->actingAs($hr)
            ->post(route('hr.karyawan.store'), $payload)
            ->assertSessionHasErrors('password');

        $this->assertDatabaseCount('karyawans', 0);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_hr_can_create_employee_account_with_a_confirmed_unique_password(): void
    {
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);

        $payload = $this->validEmployeePayload();
        $payload['password'] = 'UniqueStart88';
        $payload['password_confirmation'] = 'UniqueStart88';

        $this->actingAs($hr)
            ->post(route('hr.karyawan.store'), $payload)
            ->assertRedirect(route('hr.karyawan.index'))
            ->assertSessionHas('success');

        $employee = Karyawan::where('email', $payload['email'])->firstOrFail();
        $account = User::findOrFail($employee->user_id);

        $this->assertSame('karyawan', $account->role);
        $this->assertTrue($account->must_change_password);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('UniqueStart88', $account->password));
    }
}
