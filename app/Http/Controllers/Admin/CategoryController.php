<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryTagRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\TagResource;
use App\Models\Category;
use App\Models\Tag;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller implements HasMiddleware
{
    public function __construct(private CategoryService $categories) {}

    public static function middleware(): array
    {
        return [
            new Middleware('can:categories.view', only: ['index']),
            new Middleware('can:categories.create', only: ['store']),
            new Middleware('can:categories.edit', only: ['update']),
            new Middleware('can:categories.delete', only: ['categoryDestroy', 'tagDestroy']),
        ];
    }

    public function index(): Response
    {
        return Inertia::render('Category/Index', [
            'categories' => CategoryResource::collection(Category::latest()->get()),
            'tags' => TagResource::collection(Tag::latest()->get()),
        ]);
    }

    public function store(CategoryTagRequest $request): RedirectResponse
    {
        if ($request->validated('type') === 'category') {
            $this->categories->createCategory($request->validated());

            return redirect()->route('cms.categories.index')->with('toast-success', 'Category created successfully.');
        }

        $this->categories->createTag($request->validated());

        return redirect()->route('cms.categories.index')->with('toast-success', 'Tag created successfully.');
    }

    public function update(CategoryTagRequest $request, Category $category): RedirectResponse
    {
        $this->categories->updateCategory($category, $request->validated());

        return redirect()->route('cms.categories.index')->with('toast-success', 'Category updated successfully.');
    }

    public function categoryDestroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('cms.categories.index')->with('toast-success', 'Category deleted successfully.');
    }

    public function tagDestroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return redirect()->route('cms.categories.index')->with('toast-success', 'Tag deleted successfully.');
    }
}
