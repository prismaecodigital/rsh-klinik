<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Http\Resources\ArticleDetailResource;
use App\Http\Resources\ArticleListResource;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Services\ArticleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller implements HasMiddleware
{
    public function __construct(private ArticleService $articles) {}

    public static function middleware(): array
    {
        return [
            new Middleware('can:articles.view', only: ['index']),
            new Middleware('can:articles.create', only: ['create', 'store']),
            new Middleware('can:articles.edit', only: ['edit', 'update']),
            new Middleware('can:articles.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): Response
    {
        $search = $request->string('search')->toString();
        $status = $request->get('status', 'all');
        $categorySlug = $request->get('category', 'all');

        $articles = Article::query()
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                foreach (['title', 'content'] as $column) {
                    foreach (['en', 'id'] as $locale) {
                        $query->orWhere("{$column}->{$locale}", 'like', "%{$search}%");
                    }
                }
            }))
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->when($categorySlug !== 'all', fn ($query) => $query->whereHas('category', fn ($query) => $query
                ->whereJsonContains('slug->id', $categorySlug)
                ->orWhereJsonContains('slug->en', $categorySlug)))
            ->with('category', 'media')
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return Inertia::render('Article/Index', [
            'articles' => ArticleListResource::collection($articles),
            'categories' => Category::all()->map(fn (Category $category) => [
                'name' => $category->getTranslation('name', 'en') ?: $category->getTranslation('name', 'id'),
                'slug' => $category->getTranslation('slug', 'en') ?: $category->getTranslation('slug', 'id'),
            ]),
            'filters' => ['search' => $search, 'status' => $status, 'category' => $categorySlug],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Article/Create', [
            'categories' => Category::all(['id', 'name']),
            'tags' => Tag::all(['id', 'name']),
            'faqs' => faqOptionsFor(config('cms.article_faq_category')),
        ]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        try {
            DB::transaction(fn () => $this->articles->createArticle($request->validated(), $request->file('cover')));

            return redirect()->route('cms.articles.index')->with('toast-success', 'Article created successfully.');
        } catch (\Throwable $e) {
            Log::error('Article store failed', ['message' => $e->getMessage()]);

            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function edit(Article $article): Response
    {
        $article->load('tags', 'faqs', 'media');
        $cover = $article->getFirstMedia('cover');

        return Inertia::render('Article/Edit', [
            'articleData' => new ArticleDetailResource($article),
            'categories' => Category::all(['id', 'name']),
            'tags' => Tag::all(['id', 'name']),
            'faqs' => faqOptionsFor(config('cms.article_faq_category')),
            'coverImage' => $cover ? ['id' => $cover->id, 'url' => $cover->getUrl(), 'thumb' => $cover->getUrl('thumb')] : null,
        ]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        try {
            DB::transaction(fn () => $this->articles->updateArticle($article, $request->validated(), $request->file('cover')));

            return redirect()->route('cms.articles.index')->with('toast-success', 'Article updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Article update failed', ['message' => $e->getMessage()]);

            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function destroy(Article $article): RedirectResponse
    {
        try {
            $this->articles->deleteArticle($article);

            return redirect()->route('cms.articles.index')->with('toast-success', 'Article deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
