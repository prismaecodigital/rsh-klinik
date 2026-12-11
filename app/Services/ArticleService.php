<?php

namespace App\Services;

use App\Models\Article;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;

class ArticleService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function createArticle(array $data, ?UploadedFile $cover = null): Article
    {
        $article = Article::create($this->prepare($data));

        if ($article->status === 'published' && empty($article->published_at)) {
            $article->update(['published_at' => Carbon::now(config('app.timezone'))]);
        }

        if ($cover) {
            $this->attachCover($article, $cover);
        }

        $article->tags()->attach($data['tags'] ?? []);
        $article->faqs()->attach($data['faqs'] ?? []);

        return $article;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateArticle(Article $article, array $data, ?UploadedFile $cover = null): Article
    {
        $article->update($this->prepare($data));

        if ($cover) {
            $article->clearMediaCollection('cover');
            $this->attachCover($article, $cover);
        }

        if (isset($data['tags'])) {
            $article->tags()->sync($data['tags']);
        }

        if (isset($data['faqs'])) {
            $article->faqs()->sync($data['faqs']);
        }

        return $article;
    }

    public function deleteArticle(Article $article): bool
    {
        $article->clearMediaCollection('cover');

        return $article->delete();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepare(array $data): array
    {
        $publishedAt = ! empty($data['published_at'])
            ? Carbon::parse($data['published_at'])->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s')
            : null;

        $pair = fn (string $key): array => ['en' => $data[$key]['en'] ?? '', 'id' => $data[$key]['id'] ?? ''];

        return [
            'category_id' => $data['category'] ?? null,
            'title' => $pair('title'),
            'slug' => $pair('slug'),
            'excerpt' => $pair('excerpt'),
            'content' => $pair('content'),
            'alt' => $pair('alt'),
            'status' => $data['status'] ?? 'draft',
            'published_at' => $publishedAt,
        ];
    }

    private function attachCover(Article $article, UploadedFile $file): void
    {
        try {
            $article->addMedia($file)->withResponsiveImages()->toMediaCollection('cover');
        } catch (FileDoesNotExist|FileIsTooBig $e) {
            throw new \RuntimeException('Failed to upload cover image: '.$e->getMessage());
        }
    }
}
