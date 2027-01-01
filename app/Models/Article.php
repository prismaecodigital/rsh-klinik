<?php

namespace App\Models;

use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

#[Fillable(['category_id', 'title', 'slug', 'excerpt', 'content', 'alt', 'status', 'published_at'])]
class Article extends Model implements HasMedia
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory, HasTranslations, InteractsWithMedia;

    public array $translatable = ['title', 'slug', 'excerpt', 'content', 'alt'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /**
     * Limit the query to articles that visitors are allowed to read.
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', 'published')->where('published_at', '<=', now());
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $sizes = [
            'thumb' => [480, 270],
            'medium' => [800, 450],
            'large' => [1200, 675],
            'mobile' => [640, 360],
            'desktop' => [1600, 900],
        ];

        foreach ($sizes as $name => [$width, $height]) {
            $this->addMediaConversion($name)
                ->width($width)
                ->height($height)
                ->sharpen(10)
                ->optimize()
                ->performOnCollections('cover');
        }
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'article_tag');
    }

    public function faqs(): BelongsToMany
    {
        return $this->belongsToMany(Faq::class, 'article_faqs');
    }
}
