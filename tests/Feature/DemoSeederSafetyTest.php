<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\KaryawanSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederSafetyTest extends TestCase
{
    use RefreshDatabase;

    private function switchToProductionEnvironment(): void
    {
        $this->app['env'] = 'production';
    }

    public function test_database_seeder_refuses_to_run_in_production(): void
    {
        $this->switchToProductionEnvironment();

        $this->expectException(\RuntimeException::class);
        (new DatabaseSeeder())->run();
    }

    public function test_user_seeder_refuses_to_create_demo_accounts_in_production(): void
    {
        $this->switchToProductionEnvironment();

        $this->expectException(\RuntimeException::class);
        (new UserSeeder())->run();
    }

    public function test_employee_seeder_refuses_to_create_demo_accounts_in_production(): void
    {
        $this->switchToProductionEnvironment();

        $this->expectException(\RuntimeException::class);
        (new KaryawanSeeder())->run();
    }

    public function test_local_demo_admin_and_hr_accounts_must_change_their_initial_password(): void
    {
        (new UserSeeder())->run();

        $this->assertTrue(User::where('email', 'admin@hris.com')->firstOrFail()->must_change_password);
        $this->assertTrue(User::where('email', 'hr@hris.com')->firstOrFail()->must_change_password);
        $this->assertTrue(User::where('email', 'kasim@hris.com')->firstOrFail()->must_change_password);
    }
}
