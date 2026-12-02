@extends('layouts.app')

@section('title', ($siteName ?? 'सहकारी खबर') . ' | ' . ($siteSlogan ?? 'नेपालको राष्ट्रिय सहकारी तथा वित्तीय समाचार पोर्टल'))

@section('content')
<div class="space-y-8 pb-16">
    @php
        $heroFallbackImage = asset('image/hero-cooperative-society.png');
        $heroStory = $featured
            ?? collect($heroSliderStories ?? [])->first()
            ?? collect($latest ?? [])->first()
            ?? [
                'title' => $siteName ?? 'सहकारी खबर',
                'author' => $siteName ?? 'सहकारी खबर',
                'excerpt' => 'सहकारी, बचत तथा ऋण, र आर्थिक विकासमा आधारित तथ्यपरक नेपाली समाचार।',
                'image' => $heroFallbackImage,
                'slug' => null,
            ];

        $heroSlideImages = [
            asset('image/hero-cooperative-society.png'),
            asset('image/hero-cooperative-meeting.png'),
            asset('image/hero-cooperative-office.png'),
        ];

        $heroSlides = collect($heroSliderStories ?? [])->values()->take(3);
        while ($heroSlides->count() < 3) {
            $heroSlides->push($heroStory);
        }
        $heroSlides = $heroSlides->values();
    @endphp

    {{-- SECTION A: MAIN FEATURED HERO (Headline + Centered Author + Rotating Banner Carousel) --}}
    <section class="mx-auto max-w-6xl px-4 pt-6 pb-2 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="font-display text-2xl font-black leading-tight text-[#0f2942] dark:text-white sm:text-4xl lg:text-[2.75rem]">
                @if (! empty($heroStory['slug']))
                    <a href="{{ route('news.show', $heroStory['slug']) }}" class="transition hover:text-[#0d5c3a] dark:hover:text-emerald-300">
                        {{ $heroStory['title'] }}
                    </a>
                @else
                    {{ $heroStory['title'] }}
                @endif
            </h1>
            <p class="mt-2.5 text-sm font-semibold text-[#0d5c3a] dark:text-emerald-400 sm:text-base">
                - {{ ! empty($heroStory['author']) ? $heroStory['author'] : ($siteName ?? 'सहकारी खबर') }}
            </p>
        </div>

        <div class="relative mt-5 overflow-hidden rounded-xl border border-slate-300 bg-slate-100 shadow-sm dark:border-white/15 dark:bg-slate-800" data-hero-carousel>
            @foreach ($heroSlides as $heroIndex => $heroSlide)
                <div data-hero-slide class="{{ $heroIndex === 0 ? '' : 'hidden' }}">
                    @if (! empty($heroSlide['slug']))
                        <a href="{{ route('news.show', $heroSlide['slug']) }}" class="block">
                            <img src="{{ $heroSlideImages[$heroIndex] }}"
                                 alt="{{ $heroSlide['title'] }}"
                                 class="aspect-[16/9] max-h-[520px] w-full object-cover object-center transition duration-300 hover:scale-[1.01]">
                        </a>
                    @else
                        <img src="{{ $heroSlideImages[$heroIndex] }}"
                             alt="{{ $heroSlide['title'] }}"
                             class="aspect-[16/9] max-h-[520px] w-full object-cover object-center">
                    @endif
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 via-black/35 to-transparent px-4 pb-9 pt-16 sm:px-6">
                        <p class="line-clamp-2 max-w-3xl text-sm font-bold leading-snug text-white sm:text-lg">
                            {{ $heroSlide['title'] }}
                        </p>
                    </div>
                </div>
            @endforeach

            <img src="{{ asset('image/fev icon.png') }}"
                 alt="{{ $siteName ?? 'सहकारी खबर' }}"
                 class="pointer-events-none absolute right-4 top-4 h-12 w-12 rounded-full border-2 border-[#F4B942] bg-white p-0.5 object-contain shadow-md sm:h-16 sm:w-16">

            <div class="absolute inset-x-0 bottom-2.5 z-10 flex items-center justify-center gap-2">
                @foreach ($heroSlides as $heroIndex => $heroSlide)
                    <button type="button" data-hero-slide-button aria-label="Show hero image {{ $heroIndex + 1 }}" aria-pressed="{{ $heroIndex === 0 ? 'true' : 'false' }}" class="h-2.5 w-2.5 rounded-full border border-white/70 transition {{ $heroIndex === 0 ? 'bg-[#F4B942]' : 'bg-white/80' }}"></button>
                @endforeach
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600 dark:text-slate-300">
            <p class="line-clamp-1 max-w-4xl font-medium">
                {!! e(\Illuminate\Support\Str::limit(strip_tags($heroStory['excerpt'] ?? ''), 120)) !!}
            </p>
            @if (! empty($heroStory['slug']))
                <a href="{{ route('news.show', $heroStory['slug']) }}" class="ml-auto shrink-0 font-bold text-[#0d5c3a] transition hover:text-[#F4B942] dark:text-emerald-400">
                    विस्तृतमा
                </a>
            @endif
        </div>
    </section>

    <script>
        (function () {
            const slides = Array.from(document.querySelectorAll('[data-hero-slide]'));
            const buttons = Array.from(document.querySelectorAll('[data-hero-slide-button]'));
            if (!slides.length || slides.length !== buttons.length) {
                return;
            }

            let activeIndex = 0;
            const showSlide = (index) => {
                activeIndex = (index + slides.length) % slides.length;
                slides.forEach((slide, position) => slide.classList.toggle('hidden', position !== activeIndex));
                buttons.forEach((button, position) => {
                    const isActive = position === activeIndex;
                    button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                    button.classList.toggle('bg-[#F4B942]', isActive);
                    button.classList.toggle('bg-white/80', !isActive);
                });
            };

            buttons.forEach((button, position) => button.addEventListener('click', () => showSlide(position)));

            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                window.setInterval(() => showSlide(activeIndex + 1), 6000);
            }
        })();
    </script>

    {{-- SECTION B: ARTICLE-TOP ADVERTISEMENT --}}
    @if ($homeAdvertisements->has('article-top'))
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            @include('partials.advertisement-placement', ['advertisements' => $homeAdvertisements->get('article-top')])
        </div>
    @endif

    {{-- SECTION C: MAIN FEATURED NEWS & SIDE FEATURES --}}
    <section id="news" class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[minmax(0,1.15fr)_minmax(320px,0.85fr)]">
            @if ($featured)
                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg dark:border-white/10 dark:bg-slate-900">
                    <div class="relative">
                        @include('partials.story-media', [
                            'mediaType' => $featured['media_type'] ?? 'image',
                            'mediaUrl' => $featured['media_url'] ?? null,
                            'imageUrl' => $featured['image'],
                            'title' => $featured['title'],
                            'mediaClass' => 'aspect-[16/9] h-auto w-full object-cover transition duration-300 group-hover:scale-[1.02]',
                        ])
                        <div class="absolute right-4 top-4 flex items-center gap-2 rounded-full bg-[#1b2b1a]/70 px-3 py-1 text-xs text-white backdrop-blur-sm">
                            <span>{{ $featured['reading_time'] }}</span>
                        </div>
                        <span class="absolute left-4 top-4 rounded-full bg-[#0d5c3a] px-3 py-1 text-xs font-bold text-white shadow">
                            {{ $featured['category'] }}
                        </span>
                    </div>
                    <div class="p-8">
                        <h2 class="font-display text-2xl font-bold leading-snug text-[#0f172a] dark:text-white sm:text-3xl">
                            <a href="{{ route('news.show', $featured['slug']) }}" class="transition hover:text-emerald-700 dark:hover:text-emerald-400">{{ $featured['title'] }}</a>
                        </h2>
                        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-5 text-xs text-slate-500 dark:border-white/10 dark:text-slate-400">
                            @include('partials.author-byline', ['authorName' => $featured['author'], 'authorPhotoUrl' => $featured['author_photo'] ?? null])
                            <span>{{ $featured['published_at'] }}</span>
                        </div>
                    </div>
                </article>
            @endif

            <div class="flex flex-col gap-6">
                @foreach($sideFeatures as $item)
                    <article class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-white/10 dark:bg-slate-900 sm:flex-row">
                        <div class="relative shrink-0 sm:w-40">
                            @include('partials.story-media', [
                                'mediaType' => $item['media_type'] ?? 'image',
                                'mediaUrl' => $item['media_url'] ?? null,
                                'imageUrl' => $item['image'],
                                'title' => $item['title'],
                                'mediaClass' => 'aspect-[16/10] h-auto w-full rounded-xl object-cover sm:aspect-auto sm:h-28',
                            ])
                            <div class="absolute right-4 top-4 flex items-center gap-2 rounded-full bg-[#1b2b1a]/70 px-2.5 py-1 text-[11px] text-white backdrop-blur-sm">
                                <span>{{ $item['reading_time'] }}</span>
                            </div>
                        </div>
                        <div class="min-w-0 flex flex-1 flex-col justify-between">
                            <div>
                                <span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-[#0d5c3a] dark:bg-emerald-900/40 dark:text-emerald-300">{{ $item['category'] }}</span>
                                <h3 class="mt-2 font-display text-base font-bold leading-snug text-[#1b2b1a] dark:text-white line-clamp-2">
                                    <a href="{{ route('news.show', $item['slug']) }}" class="transition hover:text-[#2E7D32]">{{ $item['title'] }}</a>
                                </h3>
                            </div>
                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400">
                                @include('partials.author-byline', ['authorName' => $item['author'], 'authorPhotoUrl' => $item['author_photo'] ?? null, 'size' => 'compact'])
                                <span>{{ $item['published_at'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION D: ARTICLE-CENTER ADVERTISEMENT --}}
    @if ($homeAdvertisements->has('article-center'))
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            @include('partials.advertisement-placement', ['advertisements' => $homeAdvertisements->get('article-center')])
        </div>
    @endif

    {{-- SECTION E: LATEST NEWS --}}
    <section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between border-b-2 border-emerald-700 pb-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#2E7D32]">Latest</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">ताजा सहकारी तथा वित्तीय समाचार</h2>
            </div>
            <a href="{{ route('search') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 dark:text-emerald-400">सबै समाचार हेर्नुहोस् →</a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($latest as $item)
                <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg dark:border-white/10 dark:bg-slate-900">
                    @include('partials.story-media', [
                        'mediaType' => $item['media_type'] ?? 'image',
                        'mediaUrl' => $item['media_url'] ?? null,
                        'imageUrl' => $item['image'],
                        'title' => $item['title'],
                        'mediaClass' => 'aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.03]',
                    ])
                    <div class="flex flex-1 flex-col p-5">
                        <span class="inline-flex w-fit rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 dark:bg-amber-400/10 dark:text-amber-300">{{ $item['category'] }}</span>
                        <h3 class="mt-2 font-display text-lg font-bold leading-snug text-slate-900 line-clamp-2 dark:text-white">
                            <a href="{{ route('news.show', $item['slug']) }}" class="hover:text-[#0d5c3a]">{{ $item['title'] }}</a>
                        </h3>
                        <p class="mt-2 text-xs text-slate-600 dark:text-slate-300 line-clamp-2">{!! e($item['excerpt'] ?? '') !!}</p>
                        <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-xs text-slate-500 dark:border-white/10 dark:text-slate-400">
                            @include('partials.author-byline', ['authorName' => $item['author'], 'authorPhotoUrl' => $item['author_photo'] ?? null, 'size' => 'compact'])
                            <span>{{ $item['published_at'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- SECTION F: LATEST-BOTTOM ADVERTISEMENT OR HOUSE AD FALLBACK --}}
    @if ($homeAdvertisements->has('latest-bottom'))
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            @include('partials.advertisement-placement', ['advertisements' => $homeAdvertisements->get('latest-bottom')])
        </div>
    @else
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <div data-ad-placement="latest-bottom-fallback" class="rounded-2xl border border-dashed border-emerald-300 bg-emerald-50/60 p-6 text-center dark:border-emerald-700/50 dark:bg-emerald-950/20">
                <p class="font-bold text-[#0d5c3a] dark:text-emerald-400">वन र वातावरणका अभियान पाठकसम्म पुर्‍याउनुहोस्</p>
                <p class="text-xs text-slate-600 dark:text-slate-300">विज्ञापनका लागि सम्पर्क</p>
                <a href="{{ route('contact') }}" class="mt-3 inline-block rounded-full bg-[#0d5c3a] px-5 py-2 text-xs font-bold text-white shadow transition hover:bg-[#166534]">विज्ञापनका लागि सम्पर्क</a>
            </div>
        </div>
    @endif

    {{-- SECTION G: CATEGORIES SECTION --}}
    <section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
        <div class="mb-8 border-b-2 border-emerald-700 pb-2">
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#2E7D32]">Categories</p>
            <h2 class="mt-1 font-display text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">सहकारी, वन र वातावरणको १२+ प्रमुख क्षेत्र</h2>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($categories as $category)
                <a href="{{ route('category.show', $category['slug']) }}" class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md hover:border-emerald-600 dark:border-white/10 dark:bg-slate-900">
                    <div class="flex items-center gap-4">
                        <span class="text-3xl">{{ $category['icon'] ?? '📁' }}</span>
                        <div>
                            <h3 class="font-bold text-slate-900 group-hover:text-emerald-700 dark:text-white dark:group-hover:text-emerald-400">{{ $category['name'] }}</h3>
                            <span class="text-xs text-slate-500 dark:text-slate-400">{{ $category['count'] }} समाचारहरू</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- SECTION H: CATEGORIES-BOTTOM ADVERTISEMENT --}}
    @if ($homeAdvertisements->has('categories-bottom'))
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            @include('partials.advertisement-placement', ['advertisements' => $homeAdvertisements->get('categories-bottom')])
        </div>
    @endif

    {{-- SECTION I: TRENDING SECTION --}}
    <section id="wildlife" class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
        <div class="mb-8 border-b-2 border-emerald-700 pb-2">
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#2E7D32]">Trending</p>
            <h2 class="mt-1 font-display text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">सर्वाधिक रुचाइएका समाचार</h2>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
            @foreach(array_slice($trending, 0, 5) as $item)
                <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:shadow-md dark:border-white/10 dark:bg-slate-900">
                    <div class="relative overflow-hidden rounded-xl aspect-[16/10]">
                        @include('partials.story-media', [
                            'mediaType' => $item['media_type'] ?? 'image',
                            'mediaUrl' => $item['media_url'] ?? null,
                            'imageUrl' => $item['image'],
                            'title' => $item['title'],
                            'mediaClass' => 'h-full w-full object-cover transition duration-300 group-hover:scale-105',
                        ])
                    </div>
                    <span class="mt-3 inline-block text-xs font-bold text-emerald-600 dark:text-emerald-400">{{ $item['category'] }}</span>
                    <h3 class="mt-1 font-bold text-sm leading-snug line-clamp-2 text-slate-900 dark:text-white group-hover:text-emerald-700 dark:group-hover:text-emerald-400">
                        <a href="{{ route('news.show', $item['slug']) }}" aria-label="Open story: {{ $item['title'] }}" class="absolute inset-0 z-10"></a>
                        {{ $item['title'] }}
                    </h3>
                    <div class="relative mt-3 text-xs">
                        @include('partials.author-byline', ['authorName' => $item['author'], 'authorPhotoUrl' => $item['author_photo'] ?? null, 'size' => 'compact'])
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- SECTION J: TRENDING-BOTTOM ADVERTISEMENT --}}
    @if ($homeAdvertisements->has('trending-bottom'))
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            @include('partials.advertisement-placement', ['advertisements' => $homeAdvertisements->get('trending-bottom')])
        </div>
    @endif

    {{-- SECTION K: INSIGHTS & COOPERATIVE MODULES --}}
    @if ($homeAdvertisements->has('insights-top'))
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            @include('partials.advertisement-placement', ['advertisements' => $homeAdvertisements->get('insights-top')])
        </div>
    @endif

    <section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
        <div class="mb-8 border-b-2 border-emerald-700 pb-2">
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#2E7D32]">Insights</p>
            <h2 class="mt-1 font-display text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">सहकारी तथा वित्तीय मञ्च</h2>
        </div>

        {{-- Cooperative & Financial Two-Column Block --}}
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
            {{-- Cooperative Column --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-slate-900">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 dark:border-white/10">
                    <h3 class="font-bold text-lg text-[#0d5c3a] dark:text-emerald-400 flex items-center gap-2">
                        <span>🤝</span>
                        <span>सहकारी अभियान र गतिविधि</span>
                    </h3>
                    <a href="{{ route('category.show', 'sahakari-samachar') }}" class="text-xs text-emerald-700 hover:underline">सबै →</a>
                </div>
                <div class="mt-4 space-y-4">
                    @foreach($cooperativeNews as $item)
                        <div class="flex items-center gap-3">
                            @include('partials.story-media', [
                                'mediaType' => $item['media_type'] ?? 'image',
                                'mediaUrl' => $item['media_url'] ?? null,
                                'imageUrl' => $item['image'],
                                'title' => $item['title'],
                                'mediaClass' => 'h-16 w-20 rounded-lg object-cover shrink-0',
                            ])
                            <div>
                                <h4 class="text-sm font-bold leading-tight line-clamp-2">
                                    <a href="{{ route('news.show', $item['slug']) }}" class="hover:text-emerald-700 dark:text-slate-100">{{ $item['title'] }}</a>
                                </h4>
                                <span class="text-[11px] text-slate-500">{{ $item['date'] }}</span>
                                <div class="mt-2 text-[11px]">@include('partials.author-byline', ['authorName' => $item['author'], 'authorPhotoUrl' => $item['author_photo'] ?? null, 'size' => 'compact'])</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Financial & Economy Column --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-slate-900">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 dark:border-white/10">
                    <h3 class="font-bold text-lg text-[#0f2942] dark:text-blue-400 flex items-center gap-2">
                        <span>📈</span>
                        <span>आर्थिक तथा मौद्रिक विश्लेषण</span>
                    </h3>
                    <a href="{{ route('category.show', 'aarthik-samachar') }}" class="text-xs text-blue-700 hover:underline">सबै →</a>
                </div>
                <div class="mt-4 space-y-4">
                    @foreach($financialNews as $item)
                        <div class="flex items-center gap-3">
                            @include('partials.story-media', [
                                'mediaType' => $item['media_type'] ?? 'image',
                                'mediaUrl' => $item['media_url'] ?? null,
                                'imageUrl' => $item['image'],
                                'title' => $item['title'],
                                'mediaClass' => 'h-16 w-20 rounded-lg object-cover shrink-0',
                            ])
                            <div>
                                <h4 class="text-sm font-bold leading-tight line-clamp-2">
                                    <a href="{{ route('news.show', $item['slug']) }}" class="hover:text-blue-700 dark:text-slate-100">{{ $item['title'] }}</a>
                                </h4>
                                <span class="text-[11px] text-slate-500">{{ $item['date'] }}</span>
                                <div class="mt-2 text-[11px]">@include('partials.author-byline', ['authorName' => $item['author'], 'authorPhotoUrl' => $item['author_photo'] ?? null, 'size' => 'compact'])</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Success Stories & Education Cards --}}
        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach(array_merge($successStories, $educationNews, $opinions) as $item)
                <article class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 shadow-sm dark:border-white/10 dark:bg-slate-800/50">
                    <span class="text-xs font-bold text-amber-600 dark:text-amber-400">{{ $item['category'] }}</span>
                    <h4 class="mt-1 text-sm font-bold line-clamp-2">
                        <a href="{{ route('news.show', $item['slug']) }}" class="hover:text-emerald-700 dark:text-white">{{ $item['title'] }}</a>
                    </h4>
                    <p class="mt-2 text-xs text-slate-500 line-clamp-2">{!! e($item['excerpt'] ?? '') !!}</p>
                    <div class="mt-3 text-xs">@include('partials.author-byline', ['authorName' => $item['author'], 'authorPhotoUrl' => $item['author_photo'] ?? null, 'size' => 'compact'])</div>
                </article>
            @endforeach
        </div>

        @if (!empty($insights))
            <div class="mt-6 flex flex-wrap gap-2">
                @foreach($insights as $insight)
                    <a href="{{ route('category.show', ['slug' => $insight['slug']]) }}" aria-label="Open insight: {{ $insight['title'] }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-emerald-600 hover:text-emerald-700 dark:border-white/10 dark:bg-slate-800 dark:text-slate-200">
                        <span>{{ $insight['icon'] }}</span>
                        <span>{{ $insight['title'] }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    @if ($homeAdvertisements->has('insights-bottom'))
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            @include('partials.advertisement-placement', ['advertisements' => $homeAdvertisements->get('insights-bottom')])
        </div>
    @endif

    {{-- SECTION L: PHOTO & MEDIA GALLERY --}}
    <section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between border-b-2 border-emerald-700 pb-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#2E7D32]">Gallery</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">फोटो तथा गतिविधि ग्यालरी</h2>
            </div>
            <a href="{{ route('gallery') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 dark:text-emerald-400">सबै हेर्नुहोस् →</a>
        </div>
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach($gallery as $item)
                <div class="overflow-hidden rounded-xl aspect-square group relative shadow-sm">
                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-110">
                    <a href="{{ $item['image'] }}" target="_blank" rel="noopener noreferrer" aria-label="Open gallery image: {{ $item['title'] }}" class="absolute inset-0 z-10"></a>
                    <div class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition flex items-end p-2.5 text-[11px] text-white font-medium">
                        <span class="line-clamp-2">{{ $item['title'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @if ($homeAdvertisements->has('gallery-bottom'))
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            @include('partials.advertisement-placement', ['advertisements' => $homeAdvertisements->get('gallery-bottom')])
        </div>
    @endif

    {{-- SECTION: VIDEO GALLERY --}}
    <section id="videos" class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between border-b-2 border-emerald-700 pb-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#2E7D32]">Video</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">भिडियो तथा अन्तर्वार्ता</h2>
            </div>
            <a href="{{ route('category.show', 'antarwarta') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 dark:text-emerald-400">सबै हेर्नुहोस् →</a>
        </div>
        @if ($homeVideos->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($homeVideos as $video)
                    <article data-home-video-item class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-slate-900">
                        <div class="aspect-video overflow-hidden rounded-xl bg-slate-950">
                            <video controls preload="metadata" playsinline aria-label="Play video: {{ $video->title }}" class="h-full w-full rounded-xl object-contain">
                                <source src="{{ $video->image_url }}">
                                तपाईंको ब्राउजरले यो भिडियो चलाउन सक्दैन।
                            </video>
                        </div>
                        <h3 class="mt-3 line-clamp-2 text-sm font-bold">{{ $video->title }}</h3>
                    </article>
                @endforeach
            </div>
        @else
            <p class="rounded-xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                हालसम्म प्रकाशित भिडियो छैन। Admin को Media Gallery मा भिडियो थपेपछि यहाँ प्ले गर्न सक्नुहुन्छ।
            </p>
        @endif
    </section>

    {{-- SECTION N: SECTION-BOTTOM ADVERTISEMENT --}}
    @if ($homeAdvertisements->has('section-bottom'))
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            @include('partials.advertisement-placement', ['advertisements' => $homeAdvertisements->get('section-bottom')])
        </div>
    @endif

    {{-- SECTION O: FOOTER ADVERTISEMENT --}}
    @if ($homeAdvertisements->has('footer'))
        <div class="mx-auto max-w-7xl px-4 pb-12 sm:px-6 lg:px-8">
            @include('partials.advertisement-placement', ['advertisements' => $homeAdvertisements->get('footer')])
        </div>
    @endif

</div>
@endsection
