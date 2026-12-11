<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $rows = [];

        foreach (config('cms.permissions') as $module => $definition) {
            foreach ($definition['abilities'] as $ability => $label) {
                $rows[] = [
                    'slug' => "{$module}.{$ability}",
                    'label' => $label,
                    'module' => $module,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        Permission::upsert($rows, ['slug'], ['label', 'module', 'updated_at']);

        Permission::whereNotIn('slug', array_column($rows, 'slug'))->delete();
    }
}
