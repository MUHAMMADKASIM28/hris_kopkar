<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\Pengajuan;
use App\Models\Posisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrivateFileAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function employee(array $userAttributes = []): array
    {
        $user = User::factory()->create(array_merge([
            'role' => 'karyawan',
            'must_change_password' => false,
        ], $userAttributes));

        $posisi = Posisi::create([
            'nama_posisi' => 'Posisi Uji',
            'is_active' => true,
        ]);

        $karyawan = Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'NIK-' . strtoupper(substr(str_replace('-', '', $user->id), 0, 12)),
            'nama_lengkap' => $user->name,
            'posisi_id' => $posisi->id,
        ]);

        return [$user, $karyawan, $posisi];
    }

    public function test_guest_cannot_access_private_file_routes(): void
    {
        $response = $this->get('/files/absensi/not-a-record/masuk/preview');

        $response->assertRedirect(route('login'));
    }

    public function test_employee_cannot_preview_another_employees_attendance_photo(): void
    {
        [, $owner] = $this->employee();
        [$otherUser] = $this->employee();

        $absensi = Absensi::create([
            'karyawan_id' => $owner->id,
            'tanggal' => now()->toDateString(),
            'foto_masuk' => 'attendance-owner.jpg',
        ]);

        $this->actingAs($otherUser)
            ->get(route('files.absensi', [
                'absensiId' => $absensi->id,
                'jenis' => 'masuk',
                'mode' => 'preview',
            ]))
            ->assertForbidden();
    }

    public function test_employee_can_only_access_utj_for_their_own_position(): void
    {
        [, , $ownerPosition] = $this->employee();
        [$otherUser, , $otherPosition] = $this->employee();

        $this->actingAs($otherUser)
            ->get(route('files.utj', [
                'posisiId' => $ownerPosition->id,
                'mode' => 'preview',
            ]))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->get(route('files.utj', [
                'posisiId' => $otherPosition->id,
                'mode' => 'preview',
            ]))
            ->assertNotFound();
    }

    public function test_employee_cannot_download_another_employees_pengajuan_attachment(): void
    {
        [, $owner] = $this->employee();
        [$otherUser] = $this->employee();

        $pengajuan = Pengajuan::create([
            'karyawan_id' => $owner->id,
            'jenis' => 'izin',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
            'alasan' => 'Pengujian akses file',
            'lampiran' => 'private-attachment.pdf',
        ]);

        $this->actingAs($otherUser)
            ->get(route('files.pengajuan', [
                'pengajuanId' => $pengajuan->id,
                'mode' => 'download',
            ]))
            ->assertForbidden();
    }

    public function test_hr_can_reach_private_file_lookup_for_any_employee(): void
    {
        [, $owner] = $this->employee();
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);

        $absensi = Absensi::create([
            'karyawan_id' => $owner->id,
            'tanggal' => now()->toDateString(),
            'foto_masuk' => 'attendance-owner.jpg',
        ]);

        // File sengaja tidak ada di fake/local B2 disk; 404 membuktikan otorisasi lolos
        // dan controller berhenti pada pemeriksaan keberadaan file.
        $this->actingAs($hr)
            ->get(route('files.absensi', [
                'absensiId' => $absensi->id,
                'jenis' => 'masuk',
                'mode' => 'preview',
            ]))
            ->assertNotFound();
    }

    public function test_employee_can_preview_their_own_attendance_photo_from_private_storage(): void
    {
        Storage::fake('b2');
        [$user, $karyawan] = $this->employee();

        Storage::disk('b2')->put('absensi/attendance-own.jpg', 'fake-image-content');

        $absensi = Absensi::create([
            'karyawan_id' => $karyawan->id,
            'tanggal' => now()->toDateString(),
            'foto_masuk' => 'attendance-own.jpg',
        ]);

        $this->actingAs($user)
            ->get(route('files.absensi', [
                'absensiId' => $absensi->id,
                'jenis' => 'masuk',
                'mode' => 'preview',
            ]))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'inline; filename="attendance-own.jpg"')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Cache-Control', 'max-age=0, must-revalidate, private');
    }

    public function test_employee_can_download_their_own_pengajuan_attachment_from_private_storage(): void
    {
        Storage::fake('b2');
        [$user, $karyawan] = $this->employee();

        Storage::disk('b2')->put('pengajuan/own-attachment.pdf', 'fake-pdf-content');

        $pengajuan = Pengajuan::create([
            'karyawan_id' => $karyawan->id,
            'jenis' => 'izin',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
            'alasan' => 'Pengujian unduh file sendiri',
            'lampiran' => 'own-attachment.pdf',
        ]);

        $this->actingAs($user)
            ->get(route('files.pengajuan', [
                'pengajuanId' => $pengajuan->id,
                'mode' => 'download',
            ]))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename="own-attachment.pdf"')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Cache-Control', 'max-age=0, must-revalidate, private');
    }

    public function test_hr_can_preview_another_employees_private_attendance_photo(): void
    {
        Storage::fake('b2');
        [, $owner] = $this->employee();
        $hr = User::factory()->create([
            'role' => 'hr',
            'must_change_password' => false,
        ]);

        Storage::disk('b2')->put('absensi/hr-review.jpg', 'fake-image-content');

        $absensi = Absensi::create([
            'karyawan_id' => $owner->id,
            'tanggal' => now()->toDateString(),
            'foto_masuk' => 'hr-review.jpg',
        ]);

        $this->actingAs($hr)
            ->get(route('files.absensi', [
                'absensiId' => $absensi->id,
                'jenis' => 'masuk',
                'mode' => 'preview',
            ]))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'inline; filename="hr-review.jpg"')
            ->assertHeader('Cache-Control', 'max-age=0, must-revalidate, private');
    }
    public function test_private_preview_returns_not_modified_when_file_version_is_unchanged(): void
    {
        Storage::fake('b2');
        [$user, $karyawan] = $this->employee();
        Storage::disk('b2')->put('absensi/cached-preview.jpg', 'same-image-content');

        $absensi = Absensi::create([
            'karyawan_id' => $karyawan->id,
            'tanggal' => now()->toDateString(),
            'foto_masuk' => 'cached-preview.jpg',
        ]);

        $url = route('files.absensi', [
            'absensiId' => $absensi->id,
            'jenis' => 'masuk',
            'mode' => 'preview',
        ]);

        $first = $this->actingAs($user)->get($url);
        $first->assertOk()->assertHeader('Cache-Control', 'max-age=0, must-revalidate, private');
        $etag = $first->headers->get('ETag');
        $this->assertNotEmpty($etag);

        $this->get($url, ['If-None-Match' => $etag])
            ->assertStatus(304)
            ->assertHeader('ETag', $etag);
    }

    public function test_private_file_response_does_not_trust_storage_mime_metadata(): void
    {
        Storage::fake('b2');
        [$user, $karyawan] = $this->employee();

        Storage::disk('b2')->put('pengajuan/untrusted.html', '<script>alert(1)</script>');

        $pengajuan = Pengajuan::create([
            'karyawan_id' => $karyawan->id,
            'jenis' => 'izin',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
            'alasan' => 'Pengujian MIME file privat',
            'lampiran' => 'untrusted.html',
        ]);

        $this->actingAs($user)
            ->get(route('files.pengajuan', [
                'pengajuanId' => $pengajuan->id,
                'mode' => 'preview',
            ]))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/octet-stream')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Cache-Control', 'max-age=0, must-revalidate, private');
    }

    public function test_employee_cannot_access_attachment_after_pengajuan_is_cancelled(): void
    {
        [$user, $karyawan] = $this->employee();

        $pengajuan = Pengajuan::create([
            'karyawan_id' => $karyawan->id,
            'jenis' => 'izin',
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDay()->toDateString(),
            'alasan' => 'Pengujian file setelah pembatalan',
            'lampiran' => 'cancelled-attachment.pdf',
            'status' => 'menunggu',
        ]);

        $pengajuan->delete();

        $this->actingAs($user)
            ->get(route('files.pengajuan', [
                'pengajuanId' => $pengajuan->id,
                'mode' => 'download',
            ]))
            ->assertNotFound();
    }

}
