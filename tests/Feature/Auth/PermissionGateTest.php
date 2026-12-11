<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class PermissionGateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PermissionSeeder::class);
    }

    public function test_superadmin_is_allowed_every_ability(): void
    {
        $admin = User::factory()->superadmin()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('articles.delete'));
        $this->assertTrue(Gate::forUser($admin)->allows('submissions.view'));
    }

    public function test_user_without_permissions_is_denied(): void
    {
        $user = User::factory()->create();

        $this->assertTrue(Gate::forUser($user)->denies('articles.view'));
    }

    public function test_user_is_allowed_only_the_granted_abilities(): void
    {
        $user = User::factory()->withPermissions(['articles.view', 'articles.edit'])->create();

        $this->assertTrue(Gate::forUser($user)->allows('articles.view'));
        $this->assertTrue(Gate::forUser($user)->allows('articles.edit'));
        $this->assertTrue(Gate::forUser($user)->denies('articles.delete'));
        $this->assertTrue(Gate::forUser($user)->denies('faqs.view'));
    }

    public function test_inactive_superadmin_is_denied(): void
    {
        $user = User::factory()->superadmin()->inactive()->create();

        $this->assertTrue(Gate::forUser($user)->denies('articles.view'));
    }

    public function test_permission_slugs_list_matches_the_granted_permissions(): void
    {
        $user = User::factory()->withPermissions(['faqs.view', 'faqs.create'])->create();

        $this->assertEqualsCanonicalizing(['faqs.view', 'faqs.create'], $user->fresh()->permissionSlugs());
    }
}
