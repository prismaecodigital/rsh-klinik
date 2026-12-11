<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->getTranslations('title'),
            'slug' => $this->getTranslations('slug'),
            'excerpt' => $this->getTranslations('excerpt'),
            'status' => $this->status,
            'category' => $this->category?->getTranslation('name', 'en') ?: $this->category?->getTranslation('name', 'id'),
            'cover' => $this->getFirstMedia('cover')?->getUrl('thumb'),
            'published_at' => $this->published_at?->format('M, d Y'),
            'created_at' => $this->created_at?->format('M, d Y'),
        ];
    }
}
