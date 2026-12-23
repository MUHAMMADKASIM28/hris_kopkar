<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\KpiEvaluation;
use App\Models\KpiEvaluationDetail;
use App\Models\KpiTemplate;
use App\Models\Posisi;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PositionIntegritySecurityTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'must_change_password' => false,
        ]);
    }

    public function test_admin_cannot_move_position_to_another_unit_while_employees_are_assigned(): void
    {
        $admin = $this->admin();
        $unitA = UnitKerja::create(['nama_unit' => 'Unit A', 'radius_toleransi' => 50]);
        $unitB = UnitKerja::create(['nama_unit' => 'Unit B', 'radius_toleransi' => 50]);
        $position = Posisi::create([
            'unit_kerja_id' => $unitA->id,
            'nama_posisi' => 'Staf Unit A',
            'is_active' => true,
        ]);

        Karyawan::create([
            'nik' => 'POS-MOVE-001',
            'nama_lengkap' => 'Pegawai Unit A',
            'unit_kerja_id' => $unitA->id,
            'posisi_id' => $position->id,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.posisi.update', $position->id), [
                'unit_kerja_id' => $unitB->id,
                'nama_posisi' => 'Staf Unit B',
            ])
            ->assertSessionHasErrors('unit_kerja_id');

        $this->assertSame($unitA->id, $position->fresh()->unit_kerja_id);
    }

    public function test_position_with_kpi_history_cannot_be_soft_deleted_or_permanently_deleted(): void
    {
        $admin = $this->admin();
        $historicalPosition = Posisi::create([
            'nama_posisi' => 'Posisi Riwayat KPI',
            'is_active' => true,
        ]);
        $currentPosition = Posisi::create([
            'nama_posisi' => 'Posisi Pegawai Saat Ini',
            'is_active' => true,
        ]);
        $user = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);
        $employee = Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'POS-KPI-HISTORY-001',
            'nama_lengkap' => 'Pegawai Riwayat KPI',
            'posisi_id' => $currentPosition->id,
        ]);
        $template = KpiTemplate::create([
            'posisi_id' => $historicalPosition->id,
            'nama_kpi' => 'Indikator Historis',
            'target' => '100',
            'bobot' => 20,
            'is_active' => true,
        ]);
        $evaluation = KpiEvaluation::create([
            'karyawan_id' => $employee->id,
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

        $this->actingAs($admin)
            ->delete(route('admin.posisi.delete', $historicalPosition->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('posisis', [
            'id' => $historicalPosition->id,
            'deleted_at' => null,
        ]);
        $this->assertDatabaseHas('kpi_evaluation_details', ['id' => $detail->id]);

        // Simulasikan data lama yang sudah telanjur masuk Recycle Bin.
        $historicalPosition->delete();

        $this->actingAs($admin)
            ->delete(route('admin.recycle-bin.force-delete', [
                'model' => 'posisi',
                'id' => $historicalPosition->id,
            ]))
            ->assertSessionHas('error');

        $this->assertSoftDeleted('posisis', ['id' => $historicalPosition->id]);
        $this->assertDatabaseHas('kpi_evaluation_details', ['id' => $detail->id]);
    }

    public function test_admin_cannot_create_position_under_a_soft_deleted_unit(): void
    {
        $admin = $this->admin();
        $unit = UnitKerja::create([
            'nama_unit' => 'Unit Sudah Dihapus',
            'radius_toleransi' => 50,
        ]);
        $unit->delete();

        $this->actingAs($admin)
            ->post(route('admin.posisi.store'), [
                'unit_kerja_id' => $unit->id,
                'nama_posisi' => 'Posisi Tidak Valid',
            ])
            ->assertSessionHasErrors('unit_kerja_id');

        $this->assertDatabaseMissing('posisis', [
            'nama_posisi' => 'Posisi Tidak Valid',
        ]);
    }

}
