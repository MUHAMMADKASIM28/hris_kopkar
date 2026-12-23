<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\KpiEvaluation;
use App\Models\KpiEvaluationDetail;
use App\Models\KpiTemplate;
use App\Models\Posisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KpiManagementSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function hr(): User
    {
        return User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);
    }

    private function posisi(): Posisi
    {
        return Posisi::create([
            'nama_posisi' => 'Posisi KPI Security',
            'is_active' => true,
        ]);
    }

    public function test_hr_cannot_store_non_string_kpi_metadata(): void
    {
        $hr = $this->hr();
        $posisi = $this->posisi();

        $this->actingAs($hr)->post(route('hr.kpi.store'), [
            'posisi_id' => $posisi->id,
            'nama_kpi' => 'KPI Valid',
            'target' => '100',
            'bobot' => 20,
            'area_kinerja' => ['unexpected'],
        ])->assertSessionHasErrors('area_kinerja');

        $this->assertDatabaseMissing('kpi_templates', ['nama_kpi' => 'KPI Valid']);
    }

    public function test_hr_cannot_filter_kpi_evaluations_with_invalid_period(): void
    {
        $this->actingAs($this->hr())
            ->get(route('hr.kpi.evaluasi.index', ['periode' => '2026-13']))
            ->assertSessionHasErrors('periode');
    }

    public function test_hr_cannot_export_kpi_with_invalid_position_filter(): void
    {
        $this->actingAs($this->hr())
            ->get(route('hr.kpi.evaluasi.export-pdf', [
                'periode' => '2026-12',
                'posisi_id' => 'not-a-uuid',
            ]))
            ->assertSessionHasErrors('posisi_id');
    }

    public function test_hr_cannot_change_kpi_template_used_in_historical_evaluation(): void
    {
        $hr = $this->hr();
        $posisi = $this->posisi();
        $user = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);
        $karyawan = Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'KPI-HISTORY-1',
            'nama_lengkap' => $user->name,
            'posisi_id' => $posisi->id,
        ]);
        $template = KpiTemplate::create([
            'posisi_id' => $posisi->id,
            'nama_kpi' => 'Indikator Lama',
            'target' => '100',
            'bobot' => 20,
            'is_active' => true,
        ]);
        $evaluation = KpiEvaluation::create([
            'karyawan_id' => $karyawan->id,
            'periode' => '2026-12',
            'total_score' => 20,
            'status' => 'final',
        ]);
        KpiEvaluationDetail::create([
            'kpi_evaluation_id' => $evaluation->id,
            'kpi_template_id' => $template->id,
            'realisasi' => 100,
            'skor_akhir' => 20,
        ]);

        $this->actingAs($hr)
            ->put(route('hr.kpi.update', $template->id), [
                'nama_kpi' => 'Indikator Diubah',
                'target' => '200',
                'bobot' => 50,
            ])
            ->assertSessionHasErrors('nama_kpi');

        $this->assertDatabaseHas('kpi_templates', [
            'id' => $template->id,
            'nama_kpi' => 'Indikator Lama',
            'bobot' => 20,
        ]);
    }

    public function test_historical_kpi_detail_keeps_template_relation_after_template_is_soft_deleted(): void
    {
        $posisi = $this->posisi();
        $template = KpiTemplate::create([
            'posisi_id' => $posisi->id,
            'nama_kpi' => 'Indikator Arsip',
            'target' => '100',
            'bobot' => 20,
            'is_active' => true,
        ]);
        $user = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);
        $karyawan = Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'KPI-ARCHIVE-1',
            'nama_lengkap' => $user->name,
            'posisi_id' => $posisi->id,
        ]);
        $evaluation = KpiEvaluation::create([
            'karyawan_id' => $karyawan->id,
            'periode' => '2026-12',
            'total_score' => 20,
            'status' => 'final',
        ]);
        $detail = KpiEvaluationDetail::create([
            'kpi_evaluation_id' => $evaluation->id,
            'kpi_template_id' => $template->id,
            'realisasi' => 100,
            'skor_akhir' => 20,
        ]);

        $template->delete();

        $this->assertSame('Indikator Arsip', $detail->fresh()->template->nama_kpi);
    }
}
