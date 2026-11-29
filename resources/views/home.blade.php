@extends('layouts.app')

@section('title', ($siteName ?? 'सहकारी खबर') . ' | ' . ($siteSlogan ?? 'नेपालको राष्ट्रिय सहकारी तथा वित्तीय समाचार पोर्टल'))

@section('content')
<div class="space-y-8 pb-16">
    @php
        $heroFallbackImage = 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1800&q=80';
        $heroSlides = collect($heroSliderStories ?? [])->take(3)->values();
        $heroPad = [
            ['title' => $siteName ?? 'सहकारी खबर', 'category' => 'सहकारी समाचार', 'excerpt' => 'सहकारी, बचत तथा ऋण, र आर्थिक विकासमा आधारित तथ्यपरक नेपाली समाचार।', 'image' => $heroFallbackImage, 'slug' => null],
            ['title' => 'सदस्य केन्द्रित सहकारी अभ्यास', 'category' => 'मुख्य समाचार', 'excerpt' => 'सुशासन, वित्तीय साक्षरता र समुदायको आर्थिक सशक्तीकरण।', 'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1800&q=80', 'slug' => null],
            ['title' => 'सहकारीमार्फत आर्थिक विकास', 'category' => 'आर्थिक समाचार', 'excerpt' => 'बचत, ऋण र स्थानीय उद्यमलाई जोड्ने समाचार।', 'image' => 'https://images.unsplash.com/photo-1464226184884-fa280b210753?auto=format&fit=crop&w=1800&q=80', 'slug' => null],
        ];
        while ($heroSlides->count() < 3) {
            $heroSlides->push($heroPad[$heroSlides->count()]);
        }
        $heroImages = [
            asset('image/hero-sahakari-building.png'),
            asset('image/hero-cooperative-finance.jpg'),
            asset('image/hero-cooperative-savings.jpg'),
        ];
    @endphp

    {{-- SECTION A: HERO NEWS SLIDER --}}
    <section data-hero-slider class="relative isolate overflow-hidden bg-[#0b1f3a] text-white" style="height: clamp(400px, 58vw, 540px);">
        @foreach ($heroSlides as $slideIndex => $slide)
            <div data-hero-slide @if($slideIndex > 0) aria-hidden="true" @endif class="absolute inset-0 transition-opacity duration-700 motion-reduce:transition-none {{ $slideIndex === 0 ? 'opacity-100' : 'opacity-0' }}">
                <img src="{{ $heroImages[$slideIndex] ?? $heroFallbackImage }}" alt="" class="h-full w-full object-cover object-center">
                <div class="absolute inset-0 bg-gradient-to-r from-[#061424]/88 via-[#0b1f3a]/70 to-[#0b1f3a]/25"></div>
                <div class="relative mx-auto flex h-full max-w-7xl items-center px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl pb-8">
                        <span class="inline-flex items-center rounded-full bg-[#F4B942] px-3 py-1 text-[11px] font-extrabold text-[#0b1f3a]">
                            {{ $slide['category'] ?? 'समाचार' }}
                        </span>
                        <h1 class="mt-3 font-display text-2xl font-extrabold leading-snug text-white sm:text-4xl lg:text-[2.6rem]">
                            {{ $slide['title'] ?? ($siteName ?? 'सहकारी खबर') }}
                        </h1>
                        @if (! empty($slide['excerpt']))
                            <p class="mt-3 line-clamp-2 max-w-xl text-sm leading-7 text-slate-200 sm:text-base">{{ \Illuminate\Support\Str::limit(strip_tags($slide['excerpt']), 140) }}</p>
                        @endif
                        <div class="mt-5 flex flex-wrap gap-3">
                            @if (! empty($slide['slug']))
                                <a href="{{ route('news.show', $slide['slug']) }}" class="rounded-full bg-[#F4B942] px-5 py-2.5 text-sm font-bold text-[#0b1f3a] shadow transition hover:bg-[#efad1e]">पूरा पढ्नुहोस्</a>
                            @else
                                <a href="#news" class="rounded-full bg-[#F4B942] px-5 py-2.5 text-sm font-bold text-[#0b1f3a] shadow transition hover:bg-[#efad1e]">अहिले पढ्नुहोस्</a>
                            @endif
                            <a href="{{ route('category.show', 'sahakari-samachar') }}" class="rounded-full border border-white/40 bg-white/10 px-5 py-2.5 text-sm font-bold text-white backdrop-blur-sm transition hover:bg-white/20">सहकारी समाचार</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div role="group" aria-label="Hero image slides" class="absolute inset-x-0 bottom-6 z-10 flex justify-center gap-3">
            <button type="button" data-hero-slide-button aria-label="Show hero image 1" aria-pressed="true" class="h-2 w-10 rounded-full bg-[#dc2626] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#1b5e20]"></button>
            <button type="button" data-hero-slide-button aria-label="Show hero image 2" aria-pressed="false" class="h-2 w-10 rounded-full bg-white/70 transition-colors hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#1b5e20]"></button>
            <button type="button" data-hero-slide-button aria-label="Show hero image 3" aria-pressed="false" class="h-2 w-10 rounded-full bg-white/70 transition-colors hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#1b5e20]"></button>
        </div>
    </section>

    @pushOnce('scripts')
        <script>
            (() => {
                const heroSlider = document.querySelector('[data-hero-slider]');

                if (heroSlider) {
                    const heroSlides = heroSlider.querySelectorAll('[data-hero-slide]');
                    const heroSlideButtons = heroSlider.querySelectorAll('[data-hero-slide-button]');
                    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    let activeHeroSlide = 0;
                    let heroSlideTimer;

                    const showHeroSlide = (index) => {
                        activeHeroSlide = index;

                        heroSlides.forEach((slide, slideIndex) => {
                            const isActive = slideIndex === activeHeroSlide;
                            slide.classList.toggle('opacity-100', isActive);
                            slide.classList.toggle('opacity-0', ! isActive);
                            slide.setAttribute('aria-hidden', (! isActive).toString());
                        });

                        heroSlideButtons.forEach((button, buttonIndex) => {
                            const isActive = buttonIndex === activeHeroSlide;
                            button.setAttribute('aria-pressed', isActive.toString());
                            button.classList.toggle('bg-[#dc2626]', isActive);
                            button.classList.toggle('bg-white/70', ! isActive);
                        });
                    };

                    const nextHeroSlide = () => {
                        showHeroSlide((activeHeroSlide + 1) % heroSlides.length);
                    };

                    const startHeroSlideTimer = () => {
                        if (prefersReducedMotion || heroSlides.length <= 1) {
                            return;
                        }

                        clearInterval(heroSlideTimer);
                        heroSlideTimer = setInterval(nextHeroSlide, 5000);
                    };

                    heroSlideButtons.forEach((button, index) => {
                        button.addEventListener('click', () => {
                            showHeroSlide(index);
                            startHeroSlideTimer();
                        });
                    });

                    startHeroSlideTimer();
                }
            })();
        </script>
    @endPushOnce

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
                        <img src="{{ $featured['image'] }}" alt="{{ $featured['title'] }}" class="aspect-[16/9] h-auto w-full object-cover transition duration-300 group-hover:scale-[1.02]">
                        <div class="absolute right-4 top-4 flex items-center gap-2 rounded-full bg-[#1b2b1a]/70 px-3 py-1 text-xs text-white backdrop-blur-sm">
                            <span>{{ $featured['reading_time'] }}</span>
                            <span>•</span>
                            <span>{{ number_format((int) $featured['views']) }} views</span>
                        </div>
                        <span class="absolute left-4 top-4 rounded-full bg-[#0d5c3a] px-3 py-1 text-xs font-bold text-white shadow">
                            {{ $featured['category'] }}
                        </span>
                    </div>
                    <div class="p-8">
                        <h2 class="font-display text-2xl font-bold leading-snug text-[#0f172a] dark:text-white sm:text-3xl">
                            <a href="{{ route('news.show', $featured['slug']) }}" class="transition hover:text-emerald-700 dark:hover:text-emerald-400">{{ $featured['title'] }}</a>
                        </h2>
                        <div class="mt-6 flex items-center justify-between border-t border-slate-200 pt-5 text-xs text-slate-500 dark:border-white/10 dark:text-slate-400">
                            <span>{{ $featured['author'] }}</span>
                            <span>{{ $featured['published_at'] }}</span>
                        </div>
                    </div>
                </article>
            @endif

            <div class="flex flex-col gap-6">
                @foreach($sideFeatures as $item)
                    <article class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-white/10 dark:bg-slate-900 sm:flex-row">
                        <div class="relative shrink-0 sm:w-40">
                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="aspect-[16/10] h-auto w-full rounded-xl object-cover sm:aspect-auto sm:h-28">
                            <div class="absolute right-4 top-4 flex items-center gap-2 rounded-full bg-[#1b2b1a]/70 px-2.5 py-1 text-[11px] text-white backdrop-blur-sm">
                                <span>{{ $item['reading_time'] }}</span>
                                <span>•</span>
                                <span>{{ number_format((int) $item['views']) }}</span>
                            </div>
                        </div>
                        <div class="min-w-0 flex flex-1 flex-col justify-between">
                            <div>
                                <span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-[#0d5c3a] dark:bg-emerald-900/40 dark:text-emerald-300">{{ $item['category'] }}</span>
                                <h3 class="mt-2 font-display text-base font-bold leading-snug text-[#1b2b1a] dark:text-white line-clamp-2">
                                    <a href="{{ route('news.show', $item['slug']) }}" class="transition hover:text-[#2E7D32]">{{ $item['title'] }}</a>
                                </h3>
                            </div>
                            <div class="mt-3 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                                <span>{{ $item['author'] }}</span>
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
                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                    <div class="flex flex-1 flex-col p-5">
                        <span class="inline-flex w-fit rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 dark:bg-amber-400/10 dark:text-amber-300">{{ $item['category'] }}</span>
                        <h3 class="mt-2 font-display text-lg font-bold leading-snug text-slate-900 line-clamp-2 dark:text-white">
                            <a href="{{ route('news.show', $item['slug']) }}" class="hover:text-[#0d5c3a]">{{ $item['title'] }}</a>
                        </h3>
                        <p class="mt-2 text-xs text-slate-600 dark:text-slate-300 line-clamp-2">{!! e($item['excerpt'] ?? '') !!}</p>
                        <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-500 dark:border-white/10 dark:text-slate-400">
                            <span>{{ $item['author'] }}</span>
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
                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                    </div>
                    <span class="mt-3 inline-block text-xs font-bold text-emerald-600 dark:text-emerald-400">{{ $item['category'] }}</span>
                    <h3 class="mt-1 font-bold text-sm leading-snug line-clamp-2 text-slate-900 dark:text-white group-hover:text-emerald-700 dark:group-hover:text-emerald-400">
                        <a href="{{ route('news.show', $item['slug']) }}" aria-label="Open story: {{ $item['title'] }}" class="absolute inset-0 z-10"></a>
                        {{ $item['title'] }}
                    </h3>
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
                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="h-16 w-20 rounded-lg object-cover shrink-0">
                            <div>
                                <h4 class="text-sm font-bold leading-tight line-clamp-2">
                                    <a href="{{ route('news.show', $item['slug']) }}" class="hover:text-emerald-700 dark:text-slate-100">{{ $item['title'] }}</a>
                                </h4>
                                <span class="text-[11px] text-slate-500">{{ $item['date'] }}</span>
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
                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="h-16 w-20 rounded-lg object-cover shrink-0">
                            <div>
                                <h4 class="text-sm font-bold leading-tight line-clamp-2">
                                    <a href="{{ route('news.show', $item['slug']) }}" class="hover:text-blue-700 dark:text-slate-100">{{ $item['title'] }}</a>
                                </h4>
                                <span class="text-[11px] text-slate-500">{{ $item['date'] }}</span>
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
    <section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between border-b-2 border-emerald-700 pb-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#2E7D32]">Video</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">भिडियो तथा अन्तर्वार्ता</h2>
            </div>
            <a href="{{ route('category.show', 'antarwarta') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 dark:text-emerald-400">सबै हेर्नुहोस् →</a>
        </div>
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-slate-900">
                <div class="relative aspect-video rounded-xl overflow-hidden bg-slate-950 flex items-center justify-center">
                    <video controls class="h-full w-full object-cover rounded-xl" poster="https://images.unsplash.com/photo-1595974482597-4b8da8879bc5?auto=format&fit=crop&w=600&q=80">
                        <source src="https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4" type="video/mp4">
                    </video>
                </div>
                <h4 class="mt-3 text-sm font-bold line-clamp-2">सहकारी क्षेत्रमा वित्तीय सुशासन र नियमनको आवश्यकता</h4>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-slate-900">
                <div class="relative aspect-video rounded-xl overflow-hidden bg-slate-950 flex items-center justify-center">
                    <img src="https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=600&q=80" alt="Video" class="h-full w-full object-cover opacity-75">
                    <div class="absolute flex h-12 w-12 items-center justify-center rounded-full bg-emerald-600 text-white shadow-lg">
                        <svg class="h-6 w-6 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                    </div>
                </div>
                <h4 class="mt-3 text-sm font-bold line-clamp-2">साना किसानहरूको आर्थिक सशक्तीकरणमा सहकारीको योगदान</h4>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-slate-900">
                <div class="relative aspect-video rounded-xl overflow-hidden bg-slate-950 flex items-center justify-center">
                    <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=600&q=80" alt="Video" class="h-full w-full object-cover opacity-75">
                    <div class="absolute flex h-12 w-12 items-center justify-center rounded-full bg-emerald-600 text-white shadow-lg">
                        <svg class="h-6 w-6 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                    </div>
                </div>
                <h4 class="mt-3 text-sm font-bold line-clamp-2">डिजिटल सहकारी बैंकिङ र सुरक्षा सतर्कता</h4>
            </div>
        </div>
    </section>

    {{-- SECTION M: NEWSLETTER SUBSCRIPTION --}}
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-[#0d5c3a] via-[#104b32] to-[#0f2942] p-8 text-white shadow-xl lg:p-12">
            <div class="grid gap-8 lg:grid-cols-2 items-center">
                <div>
                    <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-300">
                        📬 डिजिटल न्यूजलेटर
                    </span>
                    <h3 class="mt-3 font-display text-2xl font-black sm:text-3xl">
                        सहकारी तथा वित्तीय समाचार इमेलमा पाउनुहोस्
                    </h3>
                    <p class="mt-2 text-sm text-slate-200">
                        हरेक हप्ताका प्रमुख सहकारी निर्णय, मौद्रिक नीति, नियमन, र सफलताका कथाहरू तपाईंको इनबक्समा।
                    </p>
                </div>
                <div>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col gap-3 sm:flex-row">
                        @csrf
                        <input type="email" name="email" required placeholder="तपाईंको आधिकारिक इमेल..." class="h-12 flex-1 rounded-full border border-white/20 bg-white/10 px-5 text-sm text-white placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-400">
                        <button type="submit" class="h-12 rounded-full bg-amber-400 px-6 text-sm font-bold text-slate-950 shadow transition hover:bg-amber-300">
                            सदस्यता लिनुहोस्
                        </button>
                    </form>
                </div>
            </div>
        </div>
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
