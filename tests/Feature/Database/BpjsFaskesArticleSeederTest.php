<?php

namespace Tests\Feature\Database;

use App\Models\Article;
use Database\Seeders\BpjsFaskesArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BpjsFaskesArticleSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_a_bilingual_draft_article(): void
    {
        $this->seed(BpjsFaskesArticleSeeder::class);

        $article = Article::sole();
        $this->assertSame('draft', $article->status);
        $this->assertSame('Informasi BPJS', $article->category->getTranslation('name', 'id'));
        $this->assertStringContainsString('Ubah Faskes Tingkat Pertama', $article->getTranslation('content', 'id'));
        $this->assertStringContainsString('BPJS Kesehatan', $article->getTranslation('content', 'en'));
    }

    public function test_seeder_does_not_overwrite_an_edited_article(): void
    {
        $this->seed(BpjsFaskesArticleSeeder::class);
        Article::sole()->update(['status' => 'published']);

        $this->seed(BpjsFaskesArticleSeeder::class);

        $this->assertSame('published', Article::sole()->status);
    }
}
