@extends('layouts.app')

@section('title', $category['title'] . ' | ' . ($siteName ?? 'सहकारी खबर'))

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-slate-900">
        <div class="relative">
            <img src="{{ $category['hero'] }}" alt="{{ $category['title'] }}" class="h-64 w-full object-cover sm:h-80">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-transparent"></div>
            <div class="absolute inset-0 flex items-end p-6 sm:p-10">
                <div>
                    <span class="rounded-full bg-emerald-600 px-3 py-1 text-xs font-bold uppercase tracking-wider text-white">
                        Category
                    </span>
                    <h1 class="mt-3 font-display text-2xl font-black text-white sm:text-4xl">{{ $category['title'] }}</h1>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8 border-t border-slate-100 dark:border-slate-800">
            <p class="max-w-3xl text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                {{ $category['description'] }}
            </p>
        </div>
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach($articles as $article)
            <article class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md dark:border-white/10 dark:bg-slate-900">
                <div>
                    <div class="relative aspect-[16/10] overflow-hidden rounded-xl">
                        @include('partials.story-media', [
                            'mediaType' => $article['media_type'] ?? 'image',
                            'mediaUrl' => $article['media_url'] ?? null,
                            'imageUrl' => $article['image'],
                            'title' => $article['title'],
                            'mediaClass' => 'h-full w-full object-cover transition duration-500 group-hover:scale-105',
                        ])
                        <span class="absolute left-2.5 top-2.5 rounded-md bg-slate-900/80 px-2.5 py-1 text-[10px] font-bold text-white backdrop-blur">
                            {{ $article['category'] }}
                        </span>
                    </div>
                    <div class="mt-3 flex items-center justify-between text-[11px] text-slate-500">
                        <span>📅 {{ $article['date'] }}</span>
                    </div>
                    <h3 class="mt-2 font-display text-base font-bold leading-snug text-slate-900 dark:text-white group-hover:text-emerald-700 transition line-clamp-2">
                        <a href="{{ route('news.show', $article['slug']) }}">{{ $article['title'] }}</a>
                    </h3>
                    <div class="mt-3 text-xs">@include('partials.author-byline', ['authorName' => $article['author'], 'authorPhotoUrl' => $article['author_photo'] ?? null, 'size' => 'compact'])</div>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-slate-400 line-clamp-2">
                        {{ $article['excerpt'] }}
                    </p>
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-500 dark:border-slate-800">
                    <span>⏱️ {{ $article['reading_time'] }}</span>
                    <a href="{{ route('news.show', $article['slug']) }}" class="inline-flex items-center gap-1 font-bold text-emerald-700 hover:text-emerald-800 dark:text-emerald-400">
                        <span>पूरा पढ्नुहोस्</span>
                        <span>→</span>
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    <nav class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-slate-200 pt-6 sm:flex-row dark:border-slate-800" aria-label="Category article pagination">
        <p class="text-sm text-slate-600 dark:text-slate-400">
            पृष्ठ {{ $articles->currentPage() }} / {{ $articles->lastPage() }}
            <span class="mx-1 text-slate-300 dark:text-slate-600">·</span>
            देखाइँदै {{ $articles->firstItem() ?? 0 }}–{{ $articles->lastItem() ?? 0 }} / {{ $articles->total() }} समाचार
        </p>
        <div class="flex items-center gap-1">
            @if ($articles->onFirstPage())
                <span aria-disabled="true" class="inline-flex h-9 items-center rounded-lg border border-slate-200 px-3 text-sm font-medium text-slate-400 dark:border-slate-700 dark:text-slate-500">अघिल्लो</span>
            @else
                <a href="{{ $articles->previousPageUrl() }}" rel="prev" class="inline-flex h-9 items-center rounded-lg border border-slate-200 px-3 text-sm font-medium text-slate-600 transition hover:border-emerald-600 hover:text-emerald-700 dark:border-slate-700 dark:text-slate-300 dark:hover:text-emerald-400">अघिल्लो</a>
            @endif

            @for ($page = 1; $page <= $articles->lastPage(); $page++)
                @if ($page === $articles->currentPage())
                    <span aria-current="page" class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg bg-emerald-700 px-2 text-sm font-semibold text-white">{{ $page }}</span>
                @else
                    <a href="{{ $articles->url($page) }}" aria-label="Page {{ $page }}" class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-slate-200 px-2 text-sm font-semibold text-slate-600 transition hover:border-emerald-600 hover:text-emerald-700 dark:border-slate-700 dark:text-slate-300 dark:hover:text-emerald-400">{{ $page }}</a>
                @endif
            @endfor

            @if ($articles->hasMorePages())
                <a href="{{ $articles->nextPageUrl() }}" rel="next" class="inline-flex h-9 items-center rounded-lg border border-slate-200 px-3 text-sm font-medium text-slate-600 transition hover:border-emerald-600 hover:text-emerald-700 dark:border-slate-700 dark:text-slate-300 dark:hover:text-emerald-400">अर्को</a>
            @else
                <span aria-disabled="true" class="inline-flex h-9 items-center rounded-lg border border-slate-200 px-3 text-sm font-medium text-slate-400 dark:border-slate-700 dark:text-slate-500">अर्को</span>
            @endif
        </div>
    </nav>
</section>
@endsection
