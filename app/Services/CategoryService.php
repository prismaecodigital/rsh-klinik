<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;

class CategoryService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function createCategory(array $data): Category
    {
        return Category::create($this->categoryAttributes($data));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateCategory(Category $category, array $data): Category
    {
        $category->update($this->categoryAttributes($data));

        return $category;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createTag(array $data): Tag
    {
        return Tag::create(['name' => $this->pair($data['name'])]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function categoryAttributes(array $data): array
    {
        return [
            'name' => $this->pair($data['name']),
            'slug' => [
                'en' => Str::slug($data['name']['en'] ?? ''),
                'id' => Str::slug($data['name']['id'] ?? ''),
            ],
            'cat_desc' => $this->pair($data['cat_desc'] ?? []),
        ];
    }

    /**
     * @param  array<string, string>  $translations
     * @return array<string, string>
     */
    private function pair(array $translations): array
    {
        return ['en' => $translations['en'] ?? '', 'id' => $translations['id'] ?? ''];
    }
}
