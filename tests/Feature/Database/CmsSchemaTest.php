<?php

namespace Tests\Feature\Database;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CmsSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_table_stores_username_and_access_flags(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['username', 'is_superadmin', 'is_active']));
        $this->assertFalse(Schema::hasColumn('users', 'name'));
    }

    public function test_user_cannot_hold_the_same_permission_twice(): void
    {
        $userId = $this->createUser();
        $permissionId = $this->createPermission('articles.view');

        DB::table('permission_user')->insert(['user_id' => $userId, 'permission_id' => $permissionId]);

        $this->expectException(UniqueConstraintViolationException::class);

        DB::table('permission_user')->insert(['user_id' => $userId, 'permission_id' => $permissionId]);
    }

    public function test_deleting_a_user_removes_permission_links_but_keeps_permissions(): void
    {
        $userId = $this->createUser();
        $permissionId = $this->createPermission('faqs.view');
        DB::table('permission_user')->insert(['user_id' => $userId, 'permission_id' => $permissionId]);

        DB::table('users')->where('id', $userId)->delete();

        $this->assertDatabaseMissing('permission_user', ['user_id' => $userId]);
        $this->assertDatabaseHas('permissions', ['id' => $permissionId]);
    }

    public function test_deleting_a_category_leaves_its_articles_uncategorised(): void
    {
        $categoryId = DB::table('categories')->insertGetId(['name' => json_encode(['en' => 'Health', 'id' => 'Kesehatan'])]);
        $articleId = $this->createArticle($categoryId);

        DB::table('categories')->where('id', $categoryId)->delete();

        $this->assertDatabaseHas('articles', ['id' => $articleId, 'category_id' => null]);
    }

    public function test_deleting_an_article_removes_its_tag_and_faq_links_only(): void
    {
        $articleId = $this->createArticle(null);
        $tagId = DB::table('tags')->insertGetId(['name' => json_encode(['en' => 'News', 'id' => 'Berita'])]);
        $faqId = DB::table('faqs')->insertGetId([
            'question' => json_encode(['en' => 'Q?', 'id' => 'T?']),
            'answer' => json_encode(['en' => 'A', 'id' => 'J']),
            'category' => 'General',
        ]);
        DB::table('article_tag')->insert(['article_id' => $articleId, 'tag_id' => $tagId]);
        DB::table('article_faqs')->insert(['article_id' => $articleId, 'faq_id' => $faqId]);

        DB::table('articles')->where('id', $articleId)->delete();

        $this->assertDatabaseMissing('article_tag', ['article_id' => $articleId]);
        $this->assertDatabaseMissing('article_faqs', ['article_id' => $articleId]);
        $this->assertDatabaseHas('tags', ['id' => $tagId]);
        $this->assertDatabaseHas('faqs', ['id' => $faqId]);
    }

    private function createUser(): int
    {
        return DB::table('users')->insertGetId([
            'username' => 'editor'.uniqid(),
            'email' => uniqid().'@example.test',
            'password' => 'not-used',
        ]);
    }

    private function createPermission(string $slug): int
    {
        return DB::table('permissions')->insertGetId([
            'slug' => $slug,
            'label' => $slug,
            'module' => explode('.', $slug)[0],
        ]);
    }

    private function createArticle(?int $categoryId): int
    {
        return DB::table('articles')->insertGetId([
            'category_id' => $categoryId,
            'title' => json_encode(['en' => 'Title', 'id' => 'Judul']),
            'slug' => json_encode(['en' => 'title', 'id' => 'judul']),
            'excerpt' => json_encode(['en' => 'Excerpt', 'id' => 'Ringkasan']),
            'content' => json_encode(['en' => 'Body', 'id' => 'Isi']),
            'status' => 'draft',
        ]);
    }
}
