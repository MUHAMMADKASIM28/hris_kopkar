<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\Pengajuan;
use App\Models\Posisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
    public function test_employee_can_cancel_their_own_pending_pengajuan(): void
    {
        [$user, $owner] = $this->employee('CANCEL-OWNER');
        $pengajuan = $this->pengajuan($owner->id);

        $this->actingAs($user)
            ->delete(route('karyawan.pengajuan.destroy', $pengajuan->id))
            ->assertRedirect(route('karyawan.pengajuan.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('pengajuans', [
            'id' => $pengajuan->id,
            'karyawan_id' => $owner->id,
        ]);
    }

    public function test_employee_cannot_cancel_pengajuan_already_processed_by_hr(): void
    {
        [$user, $owner] = $this->employee('CANCEL-PROCESSED');
        $pengajuan = $this->pengajuan($owner->id);
        $pengajuan->update(['status' => 'disetujui']);

        $this->actingAs($user)
            ->from(route('karyawan.pengajuan.index'))
            ->delete(route('karyawan.pengajuan.destroy', $pengajuan->id))
            ->assertRedirect(route('karyawan.pengajuan.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'karyawan_id' => $owner->id,
            'status' => 'disetujui',
            'deleted_at' => null,
        ]);
    }

    public function test_employee_without_linked_employee_record_cannot_access_pengajuan_routes(): void
    {
        $user = User::factory()->create([
            'role' => 'karyawan',
            'must_change_password' => false,
        ]);

        $this->actingAs($user)
            ->get(route('karyawan.pengajuan.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('karyawan.pengajuan.create'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('karyawan.pengajuan.store'), [
                'jenis' => 'izin',
                'tanggal_mulai' => now()->addDay()->toDateString(),
                'tanggal_selesai' => now()->addDay()->toDateString(),
                'alasan' => 'Alasan pengajuan untuk pengujian',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('pengajuans', 0);
    }


    public function test_sick_pengajuan_requires_medical_attachment(): void
    {
        [$user, $karyawan] = $this->employee('SICK-NO-FILE');

        $this->actingAs($user)
            ->from(route('karyawan.pengajuan.create'))
            ->post(route('karyawan.pengajuan.store'), [
                'jenis' => 'sakit',
                'tanggal_mulai' => now()->addDay()->toDateString(),
                'tanggal_selesai' => now()->addDay()->toDateString(),
                'alasan' => 'Tidak masuk karena kondisi kesehatan',
            ])
            ->assertRedirect(route('karyawan.pengajuan.create'))
            ->assertSessionHasErrors('lampiran');

        $this->assertDatabaseMissing('pengajuans', [
            'karyawan_id' => $karyawan->id,
            'jenis' => 'sakit',
        ]);
    }

    public function test_employee_cannot_submit_overlapping_active_pengajuan(): void
    {
        [$user, $karyawan] = $this->employee('OVERLAP');
        $existing = $this->pengajuan($karyawan->id);

        $this->actingAs($user)
            ->from(route('karyawan.pengajuan.create'))
            ->post(route('karyawan.pengajuan.store'), [
                'jenis' => 'izin',
                'tanggal_mulai' => $existing->tanggal_mulai,
                'tanggal_selesai' => $existing->tanggal_selesai,
                'alasan' => 'Pengajuan kedua dengan tanggal yang sama',
            ])
            ->assertRedirect(route('karyawan.pengajuan.create'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('pengajuans', 1);
        $this->assertDatabaseHas('pengajuans', [
            'id' => $existing->id,
            'karyawan_id' => $karyawan->id,
            'status' => 'menunggu',
            'deleted_at' => null,
        ]);
    }

    public function test_employee_can_submit_sick_pengajuan_with_private_medical_attachment(): void
    {
        Storage::fake('b2');
        [$user, $karyawan] = $this->employee('SICK-WITH-FILE');

        $this->actingAs($user)
            ->post(route('karyawan.pengajuan.store'), [
                'jenis' => 'sakit',
                'tanggal_mulai' => now()->addDay()->toDateString(),
                'tanggal_selesai' => now()->addDay()->toDateString(),
                'alasan' => 'Tidak masuk karena kondisi kesehatan',
                'lampiran' => UploadedFile::fake()->create('surat-dokter.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('karyawan.pengajuan.index'))
            ->assertSessionHas('success');

        $pengajuan = Pengajuan::where('karyawan_id', $karyawan->id)->firstOrFail();

        $this->assertSame('sakit', $pengajuan->jenis);
        $this->assertNotEmpty($pengajuan->lampiran);
        Storage::disk('b2')->assertExists('pengajuan/' . $pengajuan->lampiran);
    }


    public function test_employee_cannot_upload_unsupported_attachment_type(): void
    {
        Storage::fake('b2');
        [$user, $karyawan] = $this->employee('INVALID-FILE-TYPE');

        $this->actingAs($user)
            ->from(route('karyawan.pengajuan.create'))
            ->post(route('karyawan.pengajuan.store'), [
                'jenis' => 'izin',
                'tanggal_mulai' => now()->addDay()->toDateString(),
                'tanggal_selesai' => now()->addDay()->toDateString(),
                'alasan' => 'Pengajuan dengan lampiran tidak valid',
                'lampiran' => UploadedFile::fake()->create('script.php', 100, 'application/x-php'),
            ])
            ->assertRedirect(route('karyawan.pengajuan.create'))
            ->assertSessionHasErrors('lampiran');

        $this->assertDatabaseCount('pengajuans', 0);
        $this->assertEmpty(Storage::disk('b2')->allFiles('pengajuan'));
    }

    public function test_employee_cannot_upload_attachment_larger_than_five_megabytes(): void
    {
        Storage::fake('b2');
        [$user] = $this->employee('OVERSIZED-FILE');

        $this->actingAs($user)
            ->from(route('karyawan.pengajuan.create'))
            ->post(route('karyawan.pengajuan.store'), [
                'jenis' => 'izin',
                'tanggal_mulai' => now()->addDay()->toDateString(),
                'tanggal_selesai' => now()->addDay()->toDateString(),
                'alasan' => 'Pengajuan dengan lampiran terlalu besar',
                'lampiran' => UploadedFile::fake()->create('dokumen.pdf', 5121, 'application/pdf'),
            ])
            ->assertRedirect(route('karyawan.pengajuan.create'))
            ->assertSessionHasErrors('lampiran');

        $this->assertDatabaseCount('pengajuans', 0);
        $this->assertEmpty(Storage::disk('b2')->allFiles('pengajuan'));
    }


    public function test_uploaded_attachment_name_and_extension_are_generated_by_server(): void
    {
        Storage::fake('b2');
        [$user, $karyawan] = $this->employee('SERVER-FILENAME');

        $this->actingAs($user)
            ->post(route('karyawan.pengajuan.store'), [
                'jenis' => 'izin',
                'tanggal_mulai' => now()->addDay()->toDateString(),
                'tanggal_selesai' => now()->addDay()->toDateString(),
                'alasan' => 'Pengujian nama lampiran dari server',
                // Nama asli pengguna harus diganti dengan nama acak buatan server.
                'lampiran' => UploadedFile::fake()->createWithContent('nama-asli-pengguna.pdf', "%PDF-1.4\n% Test PDF content\n1 0 obj<</Type/Catalog>>endobj\n%%EOF"),
            ])
            ->assertRedirect(route('karyawan.pengajuan.index'))
            ->assertSessionHas('success');

        $pengajuan = Pengajuan::where('karyawan_id', $karyawan->id)->firstOrFail();

        $this->assertMatchesRegularExpression(
            '/^pengajuan_[0-9a-f-]{36}\.pdf$/i',
            $pengajuan->lampiran
        );
        $this->assertStringNotContainsString('nama-asli-pengguna', $pengajuan->lampiran);
        Storage::disk('b2')->assertExists('pengajuan/' . $pengajuan->lampiran);
    }

}
