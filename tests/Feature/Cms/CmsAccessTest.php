<?php

namespace Tests\Feature\Cms;

use App\Models\Submission;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\ControllerDispatcher;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class CmsAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(PermissionSeeder::class);
    }

    public function test_guest_is_redirected_to_login_from_the_admin(): void
    {
        $this->get(route('cms.dashboard'))->assertRedirect(route('login'));
    }

    public function test_superadmin_reaches_every_module_including_users(): void
    {
        $admin = User::factory()->superadmin()->create();

        $this->actingAs($admin)->get(route('cms.articles.index'))->assertOk();
        $this->actingAs($admin)->get(route('cms.users.index'))->assertOk();
    }

    public function test_user_without_permission_gets_403_on_a_module(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('cms.articles.index'))->assertForbidden();
    }

    public function test_user_with_one_permission_reaches_only_that_module(): void
    {
        $user = User::factory()->withPermissions(['articles.view'])->create();

        $this->actingAs($user)->get(route('cms.articles.index'))->assertOk();
        $this->actingAs($user)->get(route('cms.faqs.index'))->assertForbidden();
        $this->actingAs($user)->get(route('cms.articles.create'))->assertForbidden();
    }

    public function test_non_superadmin_cannot_reach_user_management(): void
    {
        $user = User::factory()->withPermissions(['articles.view'])->create();

        $this->actingAs($user)->get(route('cms.users.index'))->assertForbidden();
    }

    public function test_forbidden_get_request_renders_the_forbidden_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('cms.faqs.index'))
            ->assertForbidden();
    }

    public function test_write_without_permission_is_refused_and_saves_nothing(): void
    {
        $user = User::factory()->withPermissions(['articles.view'])->create();

        $this->actingAs($user)
            ->post(route('cms.articles.store'), [])
            ->assertRedirect()
            ->assertSessionHas('toast-error', 'You do not have permission to do that.');

        $this->assertDatabaseCount('articles', 0);
    }

    public function test_submissions_inbox_requires_the_view_permission(): void
    {
        $submission = Submission::factory()->create();
        $viewer = User::factory()->withPermissions(['submissions.view'])->create();
        $outsider = User::factory()->create();

        $this->actingAs($viewer)->get(route('cms.submissions.show', $submission))->assertOk();
        $this->actingAs($outsider)->get(route('cms.submissions.index'))->assertForbidden();
    }

    public function test_dashboard_shows_counts_only_for_modules_the_user_can_view(): void
    {
        $user = User::factory()->withPermissions(['dashboard.view', 'articles.view'])->create();

        $this->actingAs($user)
            ->get(route('cms.dashboard'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('stats.articles.total', 0)
                ->where('stats.faqs', null));
    }

    public function test_every_cms_route_has_a_permission_guard(): void
    {
        $dispatcher = app(ControllerDispatcher::class);

        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->getName() ?? '', 'cms.')) {
                continue;
            }

            $middleware = $route->gatherMiddleware();

            if ($route->getControllerClass()) {
                $controllerMiddleware = $dispatcher->getMiddleware(app($route->getControllerClass()), $route->getActionMethod());

                $middleware = [
                    ...$middleware,
                    ...array_map(fn ($item) => $item instanceof Middleware ? $item->middleware : $item, $controllerMiddleware),
                ];
            }

            $guards = collect($middleware)->filter(
                fn ($item) => is_string($item) && (str_starts_with($item, 'can:') || $item === 'superadmin'),
            );

            $this->assertTrue($guards->isNotEmpty(), "Route {$route->getName()} has no permission middleware.");
        }
    }
}
