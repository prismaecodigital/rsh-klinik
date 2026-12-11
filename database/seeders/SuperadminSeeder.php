<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class SuperadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $config = config('cms.superadmin');

        if (empty($config['password']) || empty($config['email'])) {
            throw new RuntimeException('Set CMS_SUPERADMIN_EMAIL and CMS_SUPERADMIN_PASSWORD before seeding.');
        }

        $user = User::firstOrNew(['username' => $config['username']]);
        $user->email = $config['email'];
        $user->password = $config['password'];
        $user->forceFill(['is_superadmin' => true, 'is_active' => true])->save();
    }
}
