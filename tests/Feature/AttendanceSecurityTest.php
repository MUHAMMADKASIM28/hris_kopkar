<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\Posisi;
use App\Models\Shift;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttendanceSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function employee(string $suffix, ?UnitKerja $unit = null): array
    {
        $user = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);

        $posisi = Posisi::create([
            'nama_posisi' => 'Posisi Absensi ' . $suffix,
            'is_active' => true,
        ]);

        $karyawan = Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'ABS-' . $suffix,
            'nama_lengkap' => $user->name,
            'posisi_id' => $posisi->id,
            'unit_kerja_id' => $unit?->id,
        ]);

        return [$user, $karyawan];
    }

    private function unit(string $name): UnitKerja
    {
        return UnitKerja::create([
            'nama_unit' => $name,
            'is_active' => true,
        ]);
    }

    private function shift(UnitKerja $unit): Shift
    {
        return Shift::create([
            'nama_shift' => 'Shift Uji ' . $unit->nama_unit,
            'unit_kerja_id' => $unit->id,
            'jam_masuk' => '08:00:00',
            'jam_pulang' => '17:00:00',
            'lintas_hari' => false,
            'is_active' => true,
        ]);
    }

    private function attendancePayload(string $shiftId): array
    {
        return [
            'shift_id' => $shiftId,
            'foto' => UploadedFile::fake()->image('selfie.jpg'),
            'latitude' => -5.1,
            'longitude' => 119.4,
        ];
    }

    public function test_employee_cannot_submit_attendance_with_latitude_outside_valid_range(): void
    {
        Storage::fake('b2');
        [$user, $karyawan] = $this->employee('BAD-LAT');
        $unit = $this->unit('Unit GPS Uji');
        $shift = $this->shift($unit);
        $payload = $this->attendancePayload($shift->id);
        $payload['latitude'] = 91;

        $this->actingAs($user)
            ->from(route('karyawan.absen.create'))
            ->post(route('karyawan.absen.store'), $payload)
            ->assertRedirect(route('karyawan.absen.create'))
            ->assertSessionHasErrors('latitude');

        $this->assertDatabaseMissing('absensis', ['karyawan_id' => $karyawan->id]);
        $this->assertEmpty(Storage::disk('b2')->allFiles('absensi'));
    }

    public function test_employee_cannot_use_shift_assigned_to_another_unit(): void
    {
        Storage::fake('b2');
        $employeeUnit = $this->unit('Unit Karyawan');
        $otherUnit = $this->unit('Unit Lain');
        [$user, $karyawan] = $this->employee('WRONG-SHIFT', $employeeUnit);
        $shift = $this->shift($otherUnit);

        $this->actingAs($user)
            ->from(route('karyawan.absen.create'))
            ->post(route('karyawan.absen.store'), $this->attendancePayload($shift->id))
            ->assertRedirect(route('karyawan.absen.create'))
            ->assertSessionHas('error', 'Shift yang Anda pilih tidak valid untuk unit kerja Anda.');

        $this->assertDatabaseMissing('absensis', ['karyawan_id' => $karyawan->id]);
        $this->assertEmpty(Storage::disk('b2')->allFiles('absensi'));
    }

    public function test_employee_cannot_upload_non_image_file_for_attendance(): void
    {
        Storage::fake('b2');
        [$user, $karyawan] = $this->employee('BAD-PHOTO');
        $unit = $this->unit('Unit Foto Uji');
        $shift = $this->shift($unit);
        $payload = $this->attendancePayload($shift->id);
        $payload['foto'] = UploadedFile::fake()->create('script.php', 20, 'application/x-php');

        $this->actingAs($user)
            ->from(route('karyawan.absen.create'))
            ->post(route('karyawan.absen.store'), $payload)
            ->assertRedirect(route('karyawan.absen.create'))
            ->assertSessionHasErrors('foto');

        $this->assertDatabaseMissing('absensis', ['karyawan_id' => $karyawan->id]);
        $this->assertEmpty(Storage::disk('b2')->allFiles('absensi'));
    }
}
