<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FaqRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $permission = $this->route('faq') ? 'faqs.edit' : 'faqs.create';

        return $this->user()->can($permission);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(config('cms.faq_categories'))],
            'question.en' => ['required', 'string'],
            'question.id' => ['required', 'string'],
            'answer.en' => ['required', 'string'],
            'answer.id' => ['required', 'string'],
        ];
    }
}
