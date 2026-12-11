<?php

namespace App\Services;

use App\Models\Permission;

class PermissionService
{
    /**
     * @return array<int, array{module: string, label: string, permissions: array<int, array{id: int, slug: string, label: string}>}>
     */
    public function grouped(): array
    {
        $labels = collect(config('cms.permissions'))->map(fn (array $module): string => $module['label']);

        return Permission::orderBy('module')->orderBy('id')->get()
            ->groupBy('module')
            ->map(fn ($items, string $module): array => [
                'module' => $module,
                'label' => $labels[$module] ?? ucfirst($module),
                'permissions' => $items->map(fn (Permission $permission): array => [
                    'id' => $permission->id,
                    'slug' => $permission->slug,
                    'label' => $permission->label,
                ])->values()->all(),
            ])
            ->values()
            ->all();
    }
}
