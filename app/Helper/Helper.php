<?php

use App\Models\Faq;

if (! function_exists('faqOptionsFor')) {
    /**
     * Build select options for the FAQs that belong to one category.
     *
     * @return array<int, array{value: int, label: string}>
     */
    function faqOptionsFor(string $category): array
    {
        return Faq::where('category', $category)
            ->get()
            ->map(fn (Faq $faq): array => ['value' => $faq->id, 'label' => $faq->getTranslation('question', 'en')])
            ->values()
            ->all();
    }
}
