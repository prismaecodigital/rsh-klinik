<?php

namespace App\Services;

use App\Models\Faq;

class FaqService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function createFaq(array $data): Faq
    {
        return Faq::create($this->attributes($data));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateFaq(Faq $faq, array $data): Faq
    {
        $faq->update($this->attributes($data));

        return $faq;
    }

    public function deleteFaq(Faq $faq): bool
    {
        return $faq->delete();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function attributes(array $data): array
    {
        $pair = fn (string $key): array => ['en' => $data[$key]['en'] ?? '', 'id' => $data[$key]['id'] ?? ''];

        return [
            'question' => $pair('question'),
            'answer' => $pair('answer'),
            'category' => $data['category'],
        ];
    }
}
