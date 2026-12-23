<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\KpiEvaluation;
use App\Models\Posisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KpiAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function employee(string $suffix): array
    {
        $user = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);

        $posisi = Posisi::create([
            'nama_posisi' => 'Posisi KPI ' . $suffix,
            'is_active' => true,
        ]);

        $karyawan = Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'KPI-' . $suffix,
            'nama_lengkap' => $user->name,
            'posisi_id' => $posisi->id,
        ]);

        return [$user, $karyawan];
    }

    private function evaluation(string $karyawanId, string $status): KpiEvaluation
    {
        return KpiEvaluation::create([
            'karyawan_id' => $karyawanId,
            'periode' => '2026-11',
            'total_score' => 85,
            'status' => $status,
        ]);
    }

    public function test_employee_can_view_their_own_final_kpi_evaluation(): void
    {
        [$user, $karyawan] = $this->employee('OWNER');
        $evaluation = $this->evaluation($karyawan->id, 'final');

        $this->actingAs($user)
            ->get(route('karyawan.kpi.show', $evaluation->id))
            ->assertOk();
    }

    public function test_employee_cannot_view_another_employees_final_kpi_evaluation(): void
    {
        [, $owner] = $this->employee('OWNER');
        [$otherUser] = $this->employee('OTHER');
        $evaluation = $this->evaluation($owner->id, 'final');

        $this->actingAs($otherUser)
            ->get(route('karyawan.kpi.show', $evaluation->id))
            ->assertNotFound();
    }

    public function test_employee_cannot_view_their_own_draft_kpi_evaluation(): void
    {
        [$user, $karyawan] = $this->employee('DRAFT');
        $evaluation = $this->evaluation($karyawan->id, 'draft');

        $this->actingAs($user)
            ->get(route('karyawan.kpi.show', $evaluation->id))
            ->assertNotFound();
    }
}
