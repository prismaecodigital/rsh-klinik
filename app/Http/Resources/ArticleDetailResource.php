<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleDetailResource extends JsonResource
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
            'category' => $this->category_id,
            'title' => $this->getTranslations('title'),
            'slug' => $this->getTranslations('slug'),
            'excerpt' => $this->getTranslations('excerpt'),
            'content' => $this->getTranslations('content'),
            'alt' => $this->getTranslations('alt'),
            'status' => $this->status,
            'published_at' => $this->published_at?->format('Y-m-d H:i:s'),
            'tags' => $this->tags->pluck('id')->all(),
            'faqs' => $this->faqs->pluck('id')->all(),
        ];
    }
}
