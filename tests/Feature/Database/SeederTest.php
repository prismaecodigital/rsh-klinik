<?php

namespace Tests\Feature\Database;

use App\Models\Permission;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\SuperadminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_permission_seeder_creates_one_row_per_configured_ability(): void
    {
        $this->seed(PermissionSeeder::class);

        $this->assertSame(14, Permission::count());
    }

    public function test_permission_seeder_is_idempotent(): void
    {
        $this->seed(PermissionSeeder::class);
        $this->seed(PermissionSeeder::class);

        $this->assertSame(14, Permission::count());
    }

    public function test_permission_seeder_removes_slugs_no_longer_in_config(): void
    {
        Permission::create(['slug' => 'legacy.view', 'label' => 'Legacy', 'module' => 'legacy']);

        $this->seed(PermissionSeeder::class);

        $this->assertDatabaseMissing('permissions', ['slug' => 'legacy.view']);
    }

    public function test_superadmin_seeder_creates_an_active_superadmin(): void
    {
        config([
            'cms.superadmin.username' => 'testadmin',
            'cms.superadmin.email' => 'admin@example.test',
            'cms.superadmin.password' => 'long-secret',
        ]);

        $this->seed(SuperadminSeeder::class);

        $admin = User::where('username', 'testadmin')->firstOrFail();
        $this->assertTrue($admin->is_superadmin);
        $this->assertTrue($admin->is_active);
        $this->assertSame('admin@example.test', $admin->email);
    }

    public function test_superadmin_seeder_refuses_to_run_without_credentials(): void
    {
        config(['cms.superadmin.email' => null, 'cms.superadmin.password' => null]);

        $this->expectException(RuntimeException::class);

        $this->seed(SuperadminSeeder::class);
    }
}
