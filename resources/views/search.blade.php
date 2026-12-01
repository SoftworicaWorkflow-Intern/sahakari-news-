@extends('layouts.app')

@section('title', 'समाचार खोज्नुहोस् | ' . ($siteName ?? 'सहकारी खबर'))

@section('content')
<section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-10 shadow-sm dark:border-white/10 dark:bg-slate-900">
        <div class="mb-6">
            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                Search News
            </span>
            <h1 class="mt-3 font-display text-2xl font-black text-slate-900 dark:text-white sm:text-3xl">
                समाचार खोज्नुहोस्
            </h1>
        </div>

        <form method="GET" action="{{ route('search') }}" class="grid gap-3 sm:grid-cols-[1fr_200px_auto]">
            <input name="q" value="{{ $query }}" placeholder="शीर्षक, लेखक वा विषय टाइप गर्नुहोस्..." class="h-12 rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            
            <select name="category" class="h-12 rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="all" @selected($category === 'all')>सबै वर्ग (All)</option>
                @foreach($categories as $option)
                    <option value="{{ $option }}" @selected($category === $option)>{{ $option }}</option>
                @endforeach
            </select>

            <button type="submit" class="h-12 rounded-xl bg-[#0d5c3a] px-6 text-sm font-bold text-white shadow hover:bg-[#166534] transition">
                खोज्नुहोस्
            </button>
        </form>

        <div class="mt-8">
            <p class="text-xs font-semibold text-slate-500 mb-4">
                खोज परिणाम: <strong class="text-slate-900 dark:text-white">{{ count($results) }}</strong> वटा समाचार फेला पर्यो
            </p>

            <div class="space-y-4">
                @forelse($results as $item)
                    <article class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-slate-50/50 p-4 sm:flex-row hover:border-emerald-500/50 transition dark:border-slate-800 dark:bg-slate-800/40">
                        @include('partials.story-media', [
                            'mediaType' => $item['media_type'] ?? 'image',
                            'mediaUrl' => $item['media_url'] ?? null,
                            'imageUrl' => $item['image'],
                            'title' => $item['title'],
                            'mediaClass' => 'h-28 w-full rounded-lg object-cover sm:w-36 shrink-0',
                        ])
                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <span class="rounded bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">{{ $item['category'] }}</span>
                                <h3 class="mt-1.5 font-display text-base font-bold text-slate-900 hover:text-emerald-700 dark:text-white">
                                    <a href="{{ route('news.show', $item['slug']) }}">{{ $item['title'] }}</a>
                                </h3>
                                <p class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $item['excerpt'] }}</p>
                            </div>
                            <div class="mt-3 flex flex-wrap items-center gap-3 text-[11px] text-slate-400">
                                <span>📅 {{ $item['date'] }}</span>
                                @include('partials.author-byline', ['authorName' => $item['author'], 'authorPhotoUrl' => $item['author_photo'] ?? null, 'size' => 'compact'])
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500">
                        कुनै परिणाम फेला परेन। कृपया फरक शब्द प्रयोग गरी पुन: खोज्नुहोस्।
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
