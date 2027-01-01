@extends('layouts.app')

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 pb-32 md:pb-20">
        <h1 class="text-3xl font-bold text-slate-900 mb-10 text-center">Artikel Kesehatan</h1>

        @if ($articles->isEmpty())
            <p class="text-center text-slate-600">Belum ada artikel.</p>
        @else
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $article)
                    <a href="{{ route('articles.show', $article->getTranslation('slug', 'id')) }}" class="flex flex-col overflow-hidden rounded-3xl bg-white border border-slate-100 shadow-soft hover:border-brand transition-colors">
                        @if ($cover = $article->getFirstMedia('cover'))
                            <img src="{{ $cover->getAvailableUrl(['medium']) }}" alt="{{ $article->getTranslation('alt', 'id') ?: $article->getTranslation('title', 'id') }}" class="aspect-video w-full object-cover" loading="lazy">
                        @endif

                        <div class="flex flex-col gap-3 p-6">
                            @if ($article->category)
                                <span class="text-sm font-semibold text-brand">{{ $article->category->getTranslation('name', 'id') }}</span>
                            @endif
                            <h2 class="text-lg font-bold text-slate-900">{{ $article->getTranslation('title', 'id') }}</h2>
                            <p class="text-slate-600">{{ $article->getTranslation('excerpt', 'id') }}</p>
                            <time datetime="{{ $article->published_at->toDateString() }}" class="text-sm text-slate-500">{{ $article->published_at->locale('id')->translatedFormat('j F Y') }}</time>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-10">{{ $articles->links() }}</div>
        @endif
    </main>
@endsection
