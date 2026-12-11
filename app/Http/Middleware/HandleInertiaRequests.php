<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return $this->appVersion() ?? parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'is_superadmin' => $user->is_superadmin,
                    'permissions' => $user->is_superadmin ? [] : $user->permissionSlugs(),
                ] : null,
            ],
            'flash' => [
                'toast-success' => $request->session()->get('toast-success'),
                'toast-error' => $request->session()->get('toast-error'),
            ],
            'appVersion' => $this->appVersion(),
        ];
    }

    private function appVersion(): ?string
    {
        $versionFile = public_path('version.json');

        if (! is_file($versionFile)) {
            return null;
        }

        return json_decode(file_get_contents($versionFile), true)['version'] ?? null;
    }
}
