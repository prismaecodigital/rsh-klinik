<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\SyncPermissionsRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserDetailResource;
use App\Http\Resources\UserListResource;
use App\Models\User;
use App\Services\PermissionService;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(private UserService $users, private PermissionService $permissions) {}

    public function index(Request $request): Response
    {
        $users = User::query()
            ->withCount('permissions')
            ->when($request->string('search')->toString(), fn ($query, $search) => $query
                ->where(fn ($query) => $query->where('username', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
            ->when($request->get('status', 'all') !== 'all', fn ($query) => $query->where('is_active', $request->get('status') === 'active'))
            ->orderBy('username')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('User/Index', [
            'users' => UserListResource::collection($users),
            'filters' => ['search' => $request->get('search', ''), 'status' => $request->get('status', 'all')],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('User/Create', ['permissionGroups' => $this->permissions->grouped()]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->users->create($request->validated());

        return redirect()->route('cms.users.index')->with('toast-success', 'User created successfully.');
    }

    public function edit(User $user): Response
    {
        return Inertia::render('User/Edit', [
            'userData' => new UserDetailResource($user->load('permissions')),
            'permissionGroups' => $this->permissions->grouped(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->users->update($user, $request->validated(), $request->user());

        return redirect()->route('cms.users.index')->with('toast-success', 'User updated successfully.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->users->delete($user, $request->user());

        return redirect()->route('cms.users.index')->with('toast-success', 'User deleted successfully.');
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        $user = $this->users->toggleActive($user, $request->user());

        return back()->with('toast-success', $user->is_active ? 'User activated.' : 'User deactivated.');
    }

    public function syncPermissions(SyncPermissionsRequest $request, User $user): RedirectResponse
    {
        $this->users->syncPermissions($user, $request->validated('permissions', []));

        return back()->with('toast-success', 'Permissions updated.');
    }
}
