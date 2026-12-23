<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrReportFilterValidationTest extends TestCase
{
    use RefreshDatabase;

    private function hr(): User
    {
        return User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);
    }

    public function test_hr_attendance_report_rejects_invalid_date_range(): void
    {
        $this->actingAs($this->hr())
            ->get(route('hr.absensi.export-pdf', [
                'start_date' => '2026-12-25',
                'end_date' => '2026-12-01',
            ]))
            ->assertSessionHasErrors('end_date');
    }

    public function test_hr_attendance_report_rejects_array_search_input(): void
    {
        $this->actingAs($this->hr())
            ->get(route('hr.absensi.index', ['q' => ['unexpected']]))
            ->assertSessionHasErrors('q');
    }

    public function test_hr_pengajuan_report_rejects_invalid_date_format(): void
    {
        $this->actingAs($this->hr())
            ->get(route('hr.pengajuan.export-pdf', [
                'start_date' => 'not-a-date',
                'end_date' => '2026-12-23',
            ]))
            ->assertSessionHasErrors('start_date');
    }

    public function test_hr_pengajuan_report_rejects_unknown_status_filter(): void
    {
        $this->actingAs($this->hr())
            ->get(route('hr.pengajuan.index', ['status' => ['unexpected']]))
            ->assertSessionHasErrors('status');
    }
}
