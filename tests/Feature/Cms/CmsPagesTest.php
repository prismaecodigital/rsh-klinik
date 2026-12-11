<?php

namespace Tests\Feature\Cms;

use App\Models\Article;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Submission;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class CmsPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(PermissionSeeder::class);
        $this->admin = User::factory()->superadmin()->create();
    }

    public function test_forbidden_page_component_exists(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('cms.faqs.index'))
            ->assertForbidden()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Errors/Forbidden'));
    }

    public function test_dashboard_page_component_exists(): void
    {
        $this->actingAs($this->admin)
            ->get(route('cms.dashboard'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Dashboard'));
    }

    public function test_article_pages_render(): void
    {
        $article = Article::factory()->create(['category_id' => Category::factory()->create()->id]);

        $this->actingAs($this->admin)
            ->get(route('cms.articles.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Article/Index')->has('articles.data', 1));

        $this->actingAs($this->admin)
            ->get(route('cms.articles.create'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Article/Create'));

        $this->actingAs($this->admin)
            ->get(route('cms.articles.edit', $article))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Article/Edit')->has('articleData'));
    }

    public function test_category_index_renders(): void
    {
        Category::factory()->create();

        $this->actingAs($this->admin)
            ->get(route('cms.categories.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Category/Index')->has('categories')->has('tags'));
    }

    public function test_faq_pages_render(): void
    {
        $faq = Faq::factory()->create(['category' => 'Article']);

        $this->actingAs($this->admin)
            ->get(route('cms.faqs.index', ['category' => 'all']))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Faq/Index')->has('faqs.data', 1));

        $this->actingAs($this->admin)
            ->get(route('cms.faqs.create'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Faq/Create'));

        $this->actingAs($this->admin)
            ->get(route('cms.faqs.edit', $faq))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Faq/Edit'));
    }

    public function test_submission_pages_render(): void
    {
        $submission = Submission::factory()->create();

        $this->actingAs($this->admin)
            ->get(route('cms.submissions.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Submission/Index')->has('submissions.data', 1));

        $this->actingAs($this->admin)
            ->get(route('cms.submissions.show', $submission))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Submission/Show'));
    }

    public function test_user_pages_render(): void
    {
        $this->actingAs($this->admin)
            ->get(route('cms.users.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('User/Index')->has('users.data', 1));

        $this->actingAs($this->admin)
            ->get(route('cms.users.create'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('User/Create')->has('permissionGroups'));

        $this->actingAs($this->admin)
            ->get(route('cms.users.edit', $this->admin))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('User/Edit')->has('userData'));
    }

    public function test_login_page_component_exists(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Auth/Login'));
    }
}
