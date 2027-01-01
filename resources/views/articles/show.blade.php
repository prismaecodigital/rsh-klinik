@extends('layouts.app')

@section('content')
    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16 pb-32 md:pb-20">
        <a href="{{ route('articles.index') }}" class="text-brand font-semibold hover:text-brand-hover">&larr; Semua artikel</a>

        <article class="mt-8">
            <header class="flex flex-col gap-3 mb-8">
                @if ($article->category)
                    <span class="text-sm font-semibold text-brand">{{ $article->category->getTranslation('name', 'id') }}</span>
                @endif
                <h1 class="text-3xl font-bold text-slate-900">{{ $article->getTranslation('title', 'id') }}</h1>
                <time datetime="{{ $article->published_at->toDateString() }}" class="text-sm text-slate-500">{{ $article->published_at->locale('id')->translatedFormat('j F Y') }}</time>
            </header>

            @if ($cover = $article->getFirstMedia('cover'))
                <img src="{{ $cover->getAvailableUrl(['large']) }}" alt="{{ $article->getTranslation('alt', 'id') ?: $article->getTranslation('title', 'id') }}" class="aspect-video w-full rounded-3xl object-cover mb-8">
            @endif

            <div class="article-content">{!! $content !!}</div>
        </article>

        <div class="mt-12">
            <x-ui.button :href="$contact['whatsappUrl']" icon="message-circle" class="px-6 rounded-full font-semibold">
                Hubungi Kami
            </x-ui.button>
        </div>
    </main>
@endsection
