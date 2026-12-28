<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'must_change_password' => false,
        ]);
    }

    public function test_hr_cannot_access_admin_dashboard(): void
    {
        $this->actingAs($this->userWithRole('hr'))
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_employee_cannot_access_admin_dashboard(): void
    {
        $this->actingAs($this->userWithRole('karyawan'))
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_cannot_access_hr_dashboard(): void
    {
        $this->actingAs($this->userWithRole('admin'))
            ->get(route('hr.dashboard'))
            ->assertForbidden();
    }

    public function test_employee_cannot_access_hr_dashboard(): void
    {
        $this->actingAs($this->userWithRole('karyawan'))
            ->get(route('hr.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_cannot_access_employee_dashboard(): void
    {
        $this->actingAs($this->userWithRole('admin'))
            ->get(route('karyawan.dashboard'))
            ->assertForbidden();
    }

    public function test_hr_cannot_access_employee_dashboard(): void
    {
        $this->actingAs($this->userWithRole('hr'))
            ->get(route('karyawan.dashboard'))
            ->assertForbidden();
    }

    public function test_employee_without_linked_employee_record_cannot_access_employee_dashboard(): void
    {
        $this->actingAs($this->userWithRole('karyawan'))
            ->get(route('karyawan.dashboard'))
            ->assertForbidden();
    }

    public function test_pengurus_can_access_only_pengurus_dashboard(): void
    {
        $pengurus = $this->userWithRole('pengurus');

        $this->actingAs($pengurus)->get(route('pengurus.dashboard'))->assertOk();
        $this->actingAs($pengurus)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($pengurus)->get(route('hr.dashboard'))->assertForbidden();
        $this->actingAs($pengurus)->get(route('karyawan.dashboard'))->assertForbidden();
        $this->actingAs($pengurus)->get(route('hr.karyawan.index'))->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_each_role_area(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('hr.dashboard'))->assertRedirect(route('login'));
        $this->get(route('pengurus.dashboard'))->assertRedirect(route('login'));
        $this->get(route('karyawan.dashboard'))->assertRedirect(route('login'));
    }
}
