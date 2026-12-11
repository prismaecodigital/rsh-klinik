<?php

namespace Tests\Feature\Cms;

use App\Models\Article;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(PermissionSeeder::class);
        Storage::fake('public');
    }

    public function test_editor_creates_a_draft_article_with_tags_and_faqs(): void
    {
        $editor = User::factory()->withPermissions(['articles.view', 'articles.create'])->create();
        $tag = Tag::factory()->create();
        $faq = Faq::factory()->create(['category' => 'Article']);

        $this->actingAs($editor)
            ->post(route('cms.articles.store'), $this->articlePayload(['tags' => [$tag->id], 'faqs' => [$faq->id]]))
            ->assertRedirect(route('cms.articles.index'))
            ->assertSessionHas('toast-success', 'Article created successfully.');

        $article = Article::firstOrFail();
        $this->assertSame('draft', $article->status);
        $this->assertSame([$tag->id], $article->tags()->pluck('tags.id')->all());
        $this->assertSame([$faq->id], $article->faqs()->pluck('faqs.id')->all());
    }

    public function test_published_article_without_a_date_is_rejected(): void
    {
        $editor = User::factory()->withPermissions(['articles.create'])->create();

        $this->actingAs($editor)
            ->post(route('cms.articles.store'), $this->articlePayload(['status' => 'published', 'published_at' => null]))
            ->assertSessionHasErrors('published_at');

        $this->assertDatabaseCount('articles', 0);
    }

    public function test_cover_image_is_stored_in_the_cover_collection(): void
    {
        $editor = User::factory()->withPermissions(['articles.create'])->create();

        $this->actingAs($editor)
            ->post(route('cms.articles.store'), $this->articlePayload(['cover' => UploadedFile::fake()->image('cover.jpg', 800, 600)]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('media', ['collection_name' => 'cover', 'model_type' => Article::class]);
    }

    public function test_cover_image_larger_than_one_megabyte_is_rejected(): void
    {
        $editor = User::factory()->withPermissions(['articles.create'])->create();

        $this->actingAs($editor)
            ->post(route('cms.articles.store'), $this->articlePayload(['cover' => UploadedFile::fake()->image('cover.jpg')->size(2048)]))
            ->assertSessionHasErrors(['cover' => 'The cover image must not exceed 1MB.']);

        $this->assertDatabaseCount('articles', 0);
    }

    public function test_update_post_route_saves_changes_to_an_existing_article(): void
    {
        $editor = User::factory()->withPermissions(['articles.edit'])->create();
        $article = Article::factory()->create(['category_id' => Category::factory()->create()->id]);

        $this->actingAs($editor)
            ->post(route('cms.articles.update-post', $article), $this->articlePayload([
                'category' => $article->category_id,
                'title' => ['en' => 'Updated', 'id' => 'Diperbarui'],
            ]))
            ->assertRedirect(route('cms.articles.index'));

        $this->assertSame('Updated', $article->fresh()->getTranslation('title', 'en'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function articlePayload(array $overrides = []): array
    {
        return array_replace([
            'category' => Category::factory()->create()->id,
            'title' => ['en' => 'Hello', 'id' => 'Halo'],
            'slug' => ['en' => 'hello', 'id' => 'halo'],
            'excerpt' => ['en' => 'Short summary', 'id' => 'Ringkasan singkat'],
            'content' => ['en' => 'Body text', 'id' => 'Isi artikel'],
            'alt' => ['en' => '', 'id' => ''],
            'status' => 'draft',
            'published_at' => null,
            'tags' => [],
            'faqs' => [],
        ], $overrides);
    }
}
