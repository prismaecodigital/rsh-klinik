<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FaqRequest;
use App\Http\Resources\FaqResource;
use App\Models\Faq;
use App\Services\FaqService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class FaqController extends Controller implements HasMiddleware
{
    public function __construct(private FaqService $faqs) {}

    public static function middleware(): array
    {
        return [
            new Middleware('can:faqs.view', only: ['index']),
            new Middleware('can:faqs.create', only: ['create', 'store']),
            new Middleware('can:faqs.edit', only: ['edit', 'update']),
            new Middleware('can:faqs.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): Response
    {
        $category = $request->get('category', 'all');

        $faqs = Faq::query()
            ->when($category !== 'all', fn ($query) => $query->where('category', $category))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Faq/Index', [
            'faqs' => FaqResource::collection($faqs),
            'faqCategories' => config('cms.faq_categories'),
            'filters' => ['category' => $category],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Faq/Create', [
            'faqCategories' => config('cms.faq_categories'),
        ]);
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        $this->faqs->createFaq($request->validated());

        return redirect()->route('cms.faqs.index')->with('toast-success', 'FAQ created successfully.');
    }

    public function edit(Faq $faq): Response
    {
        return Inertia::render('Faq/Edit', [
            'faq' => new FaqResource($faq),
            'faqCategories' => config('cms.faq_categories'),
        ]);
    }

    public function update(FaqRequest $request, Faq $faq): RedirectResponse
    {
        $this->faqs->updateFaq($faq, $request->validated());

        return redirect()->route('cms.faqs.index')->with('toast-success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $this->faqs->deleteFaq($faq);

        return redirect()->route('cms.faqs.index')->with('toast-success', 'FAQ deleted successfully.');
    }
}
