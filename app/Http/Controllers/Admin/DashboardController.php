<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleListResource;
use App\Models\Article;
use App\Models\Faq;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:dashboard.view', only: ['index']),
        ];
    }

    public function index(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Dashboard', [
            'stats' => [
                'articles' => $user->can('articles.view') ? [
                    'total' => Article::count(),
                    'published' => Article::where('status', 'published')->count(),
                    'draft' => Article::where('status', 'draft')->count(),
                ] : null,
                'faqs' => $user->can('faqs.view') ? Faq::count() : null,
                'submissions' => $user->can('submissions.view') ? Submission::count() : null,
            ],
            'recentArticles' => $user->can('articles.view')
                ? ArticleListResource::collection(Article::with('category', 'media')->latest()->limit(5)->get())
                : [],
        ]);
    }
}
