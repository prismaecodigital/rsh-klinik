<?php

namespace Tests\Feature\Cms;

use App\Models\Category;
use App\Models\Faq;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(PermissionSeeder::class);
    }

    public function test_category_slugs_are_generated_from_the_names(): void
    {
        $editor = User::factory()->withPermissions(['categories.create'])->create();

        $this->actingAs($editor)
            ->post(route('cms.categories.store'), [
                'type' => 'category',
                'name' => ['en' => 'Health Care', 'id' => 'Perawatan Sehat'],
                'cat_desc' => ['en' => 'Care', 'id' => 'Perawatan'],
            ])
            ->assertRedirect(route('cms.categories.index'));

        $category = Category::firstOrFail();
        $this->assertSame('health-care', $category->getTranslation('slug', 'en'));
        $this->assertSame('perawatan-sehat', $category->getTranslation('slug', 'id'));
    }

    public function test_tag_is_created_without_a_description(): void
    {
        $editor = User::factory()->withPermissions(['categories.create'])->create();

        $this->actingAs($editor)
            ->post(route('cms.categories.store'), [
                'type' => 'tag',
                'name' => ['en' => 'News', 'id' => 'Berita'],
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('tags', 1);
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_category_without_a_description_is_rejected(): void
    {
        $editor = User::factory()->withPermissions(['categories.create'])->create();

        $this->actingAs($editor)
            ->post(route('cms.categories.store'), [
                'type' => 'category',
                'name' => ['en' => 'Health', 'id' => 'Kesehatan'],
            ])
            ->assertSessionHasErrors(['cat_desc.en', 'cat_desc.id']);

        $this->assertDatabaseCount('categories', 0);
    }

    public function test_faq_with_an_unknown_category_is_rejected(): void
    {
        $editor = User::factory()->withPermissions(['faqs.create'])->create();

        $this->actingAs($editor)
            ->post(route('cms.faqs.store'), [
                'category' => 'Unknown',
                'question' => ['en' => 'Q?', 'id' => 'T?'],
                'answer' => ['en' => 'A', 'id' => 'J'],
            ])
            ->assertSessionHasErrors('category');

        $this->assertDatabaseCount('faqs', 0);
    }

    public function test_faq_options_for_a_category_list_only_its_faqs(): void
    {
        Faq::factory()->create([
            'category' => 'Article',
            'question' => ['en' => 'Article question?', 'id' => 'Pertanyaan artikel?'],
        ]);
        Faq::factory()->create(['category' => 'Pricing']);

        $options = faqOptionsFor('Article');

        $this->assertCount(1, $options);
        $this->assertSame('Article question?', $options[0]['label']);
    }
}
