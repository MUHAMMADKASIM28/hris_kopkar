<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdoptPrismaSchemaCommandTest extends TestCase
{
    public function test_schema_adoption_refuses_non_postgresql_connections(): void
    {
        $this->artisan('db:adopt-prisma-schema')
            ->expectsOutput('Perintah ini hanya boleh dijalankan pada koneksi PostgreSQL.')
            ->assertExitCode(1);
    }
}
