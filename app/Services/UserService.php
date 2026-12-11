<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = new User(['username' => $data['username'], 'email' => $data['email']]);
            $user->password = $data['password'];
            $user->forceFill([
                'is_superadmin' => (bool) ($data['is_superadmin'] ?? false),
                'is_active' => (bool) ($data['is_active'] ?? true),
            ])->save();

            $this->syncPermissions($user, $data['permissions'] ?? []);

            return $user;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(User $user, array $data, User $actor): User
    {
        $isSuperadmin = (bool) ($data['is_superadmin'] ?? $user->is_superadmin);
        $isActive = (bool) ($data['is_active'] ?? $user->is_active);

        if ($user->is_superadmin && (! $isSuperadmin || ! $isActive)) {
            $this->assertNotLastSuperadmin($user, 'demote or deactivate');
        }

        if ($user->is($actor) && ! $isActive) {
            $this->fail('You cannot deactivate your own account.');
        }

        return DB::transaction(function () use ($user, $data, $isSuperadmin, $isActive) {
            $user->fill(['username' => $data['username'], 'email' => $data['email']]);

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            $user->forceFill(['is_superadmin' => $isSuperadmin, 'is_active' => $isActive])->save();

            if (array_key_exists('permissions', $data)) {
                $this->syncPermissions($user, $data['permissions'] ?? []);
            }

            return $user;
        });
    }

    public function toggleActive(User $user, User $actor): User
    {
        if ($user->is_active) {
            if ($user->is($actor)) {
                $this->fail('You cannot deactivate your own account.');
            }

            if ($user->is_superadmin) {
                $this->assertNotLastSuperadmin($user, 'deactivate');
            }
        }

        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return $user;
    }

    public function delete(User $user, User $actor): void
    {
        if ($user->is($actor)) {
            $this->fail('You cannot delete your own account.');
        }

        if ($user->is_superadmin) {
            $this->assertNotLastSuperadmin($user, 'delete');
        }

        $user->delete();
    }

    /**
     * @param  array<int, int>  $permissionIds
     */
    public function syncPermissions(User $user, array $permissionIds): void
    {
        $valid = Permission::whereIn('id', $permissionIds)->pluck('id')->all();

        DB::transaction(fn () => $user->permissions()->sync($valid));

        $user->flushPermissionCache();
    }

    private function assertNotLastSuperadmin(User $user, string $action): void
    {
        $others = User::where('is_superadmin', true)
            ->where('is_active', true)
            ->whereKeyNot($user->getKey())
            ->exists();

        if (! $others) {
            $this->fail("You cannot {$action} the last active superadmin.");
        }
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['error' => $message]);
    }
}
