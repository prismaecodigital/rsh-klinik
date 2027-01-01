<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Services\ArticleHtmlSanitizer;
use App\Services\ClinicContentService;
use Illuminate\Contracts\View\View;

class PublicArticleController extends Controller
{
    public function __construct(private ClinicContentService $clinicContent) {}

    public function index(): View
    {
        $layout = $this->clinicContent->layoutData();

        return view('articles.index', [
            ...$layout,
            'seo' => [
                ...$layout['seo'],
                'title' => 'Artikel Kesehatan | '.$layout['brandName'],
                'description' => 'Informasi dan panduan kesehatan dari '.$layout['brandName'].'.',
            ],
            'articles' => Article::query()
                ->published()
                ->with('category', 'media')
                ->latest('published_at')
                ->paginate(9),
        ]);
    }

    public function show(string $slug, ArticleHtmlSanitizer $sanitizer): View
    {
        $article = Article::query()
            ->published()
            ->where('slug->id', $slug)
            ->with('category', 'media')
            ->firstOrFail();

        $layout = $this->clinicContent->layoutData();

        return view('articles.show', [
            ...$layout,
            'seo' => [
                ...$layout['seo'],
                'title' => $article->getTranslation('title', 'id').' | '.$layout['brandName'],
                'description' => $article->getTranslation('excerpt', 'id'),
            ],
            'article' => $article,
            'content' => $sanitizer->sanitize($article->getTranslation('content', 'id')),
        ]);
    }
}
