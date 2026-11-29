@extends('layouts.app')

@section('title', 'फोटो तथा मिडिया ग्यालरी | ' . ($siteName ?? 'सहकारी खबर'))

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="mb-10 text-center">
        <span class="rounded-full bg-emerald-100 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
            Cooperative Media
        </span>
        <h1 class="mt-3 font-display text-3xl font-black text-[#0d5c3a] dark:text-emerald-400 sm:text-4xl">
            फोटो तथा मिडिया ग्यालरी
        </h1>
        <p class="mt-2 text-sm text-slate-500">
            सहकारी साधारण सभा, तालिम, कृषि परियोजना तथा सामुदायिक गतिविधिहरूका तस्बिरहरू
        </p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach($galleryItems as $item)
            <figure class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-slate-900">
                <a href="{{ $item['image'] }}" target="_blank" rel="noopener" aria-label="Open gallery image: {{ $item['title'] }}" class="block cursor-zoom-in overflow-hidden aspect-[4/3]">
                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                </a>
                <figcaption class="p-4">
                    <span class="inline-block rounded-md bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-slate-800 dark:text-emerald-300">
                        {{ $item['category'] }}
                    </span>
                    <h3 class="mt-1.5 text-xs font-bold text-slate-900 dark:text-white line-clamp-2">
                        {{ $item['title'] }}
                    </h3>
                </figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endsection
