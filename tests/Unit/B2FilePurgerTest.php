<?php

namespace Tests\Unit;

use App\Support\B2FilePurger;
use Aws\Result;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class B2FilePurgerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_delete_if_present_returns_false_when_no_versions_exist(): void
    {
        config(['filesystems.disks.b2.bucket' => 'private-test-bucket']);

        $client = Mockery::mock();
        $client->shouldReceive('listObjectVersions')
            ->once()
            ->with(['Bucket' => 'private-test-bucket', 'Prefix' => 'absensi/photo.jpg'])
            ->andReturn(new Result([
                'Versions' => [],
                'DeleteMarkers' => [],
                'IsTruncated' => false,
            ]));

        $disk = new class($client) {
            public function __construct(private object $client) {}
            public function getClient(): object { return $this->client; }
        };

        Storage::shouldReceive('disk')->once()->with('b2')->andReturn($disk);

        $this->assertFalse(B2FilePurger::deleteIfPresent('absensi/photo.jpg'));
    }

    public function test_delete_if_present_removes_versions_and_delete_markers_then_verifies(): void
    {
        config(['filesystems.disks.b2.bucket' => 'private-test-bucket']);

        $client = Mockery::mock();
        $client->shouldReceive('listObjectVersions')
            ->twice()
            ->with(['Bucket' => 'private-test-bucket', 'Prefix' => 'absensi/photo.jpg'])
            ->andReturn(
                new Result([
                    'Versions' => [
                        ['Key' => 'absensi/photo.jpg', 'VersionId' => 'version-1'],
                    ],
                    'DeleteMarkers' => [
                        ['Key' => 'absensi/photo.jpg', 'VersionId' => 'marker-1'],
                    ],
                    'IsTruncated' => false,
                ]),
                new Result([
                    'Versions' => [],
                    'DeleteMarkers' => [],
                    'IsTruncated' => false,
                ])
            );

        $client->shouldReceive('deleteObjects')
            ->once()
            ->with([
                'Bucket' => 'private-test-bucket',
                'Delete' => [
                    'Objects' => [
                        ['Key' => 'absensi/photo.jpg', 'VersionId' => 'version-1'],
                        ['Key' => 'absensi/photo.jpg', 'VersionId' => 'marker-1'],
                    ],
                    'Quiet' => false,
                ],
            ])
            ->andReturn(new Result(['Errors' => []]));

        $disk = new class($client) {
            public function __construct(private object $client) {}
            public function getClient(): object { return $this->client; }
        };

        Storage::shouldReceive('disk')->once()->with('b2')->andReturn($disk);

        $this->assertTrue(B2FilePurger::deleteIfPresent('absensi/photo.jpg'));
    }
}
