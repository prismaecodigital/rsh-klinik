<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicArticleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_index_lists_only_published_articles(): void
    {
        Article::factory()->published()->create(['title' => ['id' => 'Artikel Terbit', 'en' => 'Published']]);
        Article::factory()->create(['title' => ['id' => 'Artikel Draf', 'en' => 'Draft']]);
        Article::factory()->published()->create([
            'title' => ['id' => 'Artikel Terjadwal', 'en' => 'Scheduled'],
            'published_at' => now()->addDay(),
        ]);

        $response = $this->get(route('articles.index'));

        $response->assertOk();
        $response->assertSee('Artikel Terbit');
        $response->assertDontSee('Artikel Draf');
        $response->assertDontSee('Artikel Terjadwal');
    }

    public function test_index_shows_an_empty_state(): void
    {
        $this->get(route('articles.index'))->assertOk()->assertSee('Belum ada artikel.');
    }

    public function test_published_article_is_readable_by_its_indonesian_slug(): void
    {
        Article::factory()->published()->create([
            'title' => ['id' => 'Panduan BPJS', 'en' => 'BPJS Guide'],
            'slug' => ['id' => 'panduan-bpjs', 'en' => 'bpjs-guide'],
            'content' => ['id' => '<p>Isi <strong>panduan</strong></p>', 'en' => '<p>Guide</p>'],
        ]);

        $response = $this->get(route('articles.show', 'panduan-bpjs'));

        $response->assertOk();
        $response->assertSee('Panduan BPJS');
        $response->assertSee('<strong>panduan</strong>', false);
        $response->assertSee(route('home').'#faq', false);
    }

    public function test_draft_article_is_not_found(): void
    {
        Article::factory()->create(['slug' => ['id' => 'draf', 'en' => 'draft']]);

        $this->get(route('articles.show', 'draf'))->assertNotFound();
    }

    public function test_article_content_is_sanitized(): void
    {
        Article::factory()->published()->create([
            'slug' => ['id' => 'aman', 'en' => 'safe'],
            'content' => [
                'id' => '<p onclick="steal()">Teks</p><script>steal()</script><a href="javascript:steal()">tautan</a><img src="x" onerror="steal()">',
                'en' => 'x',
            ],
        ]);

        $response = $this->get(route('articles.show', 'aman'));

        $response->assertOk();
        $response->assertSee('<p>Teks</p><a>tautan</a>', false);
        $response->assertDontSee('steal()', false);
    }
}
