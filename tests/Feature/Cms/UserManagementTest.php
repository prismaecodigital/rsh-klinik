<?php

namespace Tests\Feature\Cms;

use App\Models\Permission;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(PermissionSeeder::class);
    }

    public function test_superadmin_creates_a_user_with_selected_permissions(): void
    {
        $admin = User::factory()->superadmin()->create();
        $ids = Permission::whereIn('slug', ['articles.view', 'faqs.view'])->pluck('id')->all();

        $this->actingAs($admin)
            ->post(route('cms.users.store'), [
                'username' => 'editor_one',
                'email' => 'editor@example.test',
                'password' => 'long-secret',
                'password_confirmation' => 'long-secret',
                'is_active' => true,
                'is_superadmin' => false,
                'permissions' => $ids,
            ])
            ->assertRedirect(route('cms.users.index'));

        $user = User::where('username', 'editor_one')->firstOrFail();
        $this->assertEqualsCanonicalizing(['articles.view', 'faqs.view'], $user->permissionSlugs());
        $this->assertTrue(Hash::check('long-secret', $user->password));
    }

    public function test_sync_permissions_assigns_and_revokes(): void
    {
        $admin = User::factory()->superadmin()->create();
        $user = User::factory()->create();
        $viewId = Permission::where('slug', 'articles.view')->value('id');
        $editId = Permission::where('slug', 'articles.edit')->value('id');

        $this->actingAs($admin)
            ->put(route('cms.users.permissions.sync', $user), ['permissions' => [$viewId, $editId]])
            ->assertRedirect();
        $this->assertEqualsCanonicalizing(['articles.view', 'articles.edit'], $user->fresh()->permissionSlugs());

        $this->actingAs($admin)
            ->put(route('cms.users.permissions.sync', $user), ['permissions' => [$viewId]])
            ->assertRedirect();
        $this->assertSame(['articles.view'], $user->fresh()->permissionSlugs());
    }

    public function test_superadmin_cannot_delete_or_deactivate_their_own_account(): void
    {
        $admin = User::factory()->superadmin()->create();
        User::factory()->superadmin()->create();

        $this->actingAs($admin)
            ->delete(route('cms.users.destroy', $admin))
            ->assertSessionHasErrors(['error' => 'You cannot delete your own account.']);

        $this->actingAs($admin)
            ->patch(route('cms.users.toggle-active', $admin))
            ->assertSessionHasErrors(['error' => 'You cannot deactivate your own account.']);

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'is_active' => true]);
    }

    public function test_toggle_active_deactivates_and_reactivates_a_user(): void
    {
        $admin = User::factory()->superadmin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)->patch(route('cms.users.toggle-active', $user))->assertRedirect();
        $this->assertFalse($user->fresh()->is_active);

        $this->actingAs($admin)->patch(route('cms.users.toggle-active', $user))->assertRedirect();
        $this->assertTrue($user->fresh()->is_active);
    }

    public function test_deleting_a_user_removes_their_permission_links(): void
    {
        $admin = User::factory()->superadmin()->create();
        $user = User::factory()->withPermissions(['faqs.view'])->create();

        $this->actingAs($admin)
            ->delete(route('cms.users.destroy', $user))
            ->assertRedirect(route('cms.users.index'));

        $this->assertDatabaseMissing('permission_user', ['user_id' => $user->id]);
    }
}
