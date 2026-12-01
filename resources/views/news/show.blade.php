@extends('layouts.app')

@section('title', $article['title'] . ' | ' . ($siteName ?? 'सहकारी खबर'))

@section('content')
<div class="bg-[#f8fafc] text-slate-900 dark:bg-[#0b131e] dark:text-slate-100">
    <div class="mx-auto max-w-7xl px-4 pb-20 pt-8 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb Navigation --}}
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500">
            <a href="{{ route('home') }}" class="transition hover:text-emerald-700">गृहपृष्ठ</a>
            <span>/</span>
            <a href="{{ route('category.show', !empty($article['category_slug']) ? $article['category_slug'] : 'sahakari-samachar') }}" class="transition hover:text-emerald-700">{{ $article['category'] }}</a>
            <span>/</span>
            <span class="text-slate-700 dark:text-slate-300 line-clamp-1 max-w-md">{{ $article['title'] }}</span>
        </nav>

        <div class="grid grid-cols-1 gap-10 xl:grid-cols-[minmax(0,7fr)_minmax(280px,3fr)]">
            
            {{-- Main Article Body --}}
            <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm dark:border-white/10 dark:bg-slate-900">
                <header>
                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                        {{ $article['category'] }}
                    </span>

                    <h1 class="mt-4 font-display text-2xl font-black leading-tight text-slate-900 dark:text-white sm:text-3xl lg:text-4xl">
                        {{ $article['title'] }}
                    </h1>

                    @if (! empty($article['title_en']))
                        <h2 class="mt-2 text-base font-semibold text-slate-500 dark:text-slate-400">
                            {{ $article['title_en'] }}
                        </h2>
                    @endif

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-y border-slate-200 py-3.5 text-xs text-slate-600 dark:border-slate-800 dark:text-slate-400">
                        <div class="flex items-center gap-3">
                            @include('partials.author-byline', ['authorName' => $article['author'], 'authorPhotoUrl' => $article['author_photo'] ?? null])
                            @if (! empty($article['reporter']))
                                <span>({{ $article['reporter'] }})</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <span>📅 {{ $article['date'] }}</span>
                            <span>•</span>
                            <span>⏱️ {{ $article['reading_time'] }} पढ्ने समय</span>
                        </div>
                    </div>
                </header>

                {{-- Featured Image --}}
                <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 dark:border-slate-800">
                    @include('partials.story-media', [
                        'mediaType' => $article['media_type'] ?? 'image',
                        'mediaUrl' => $article['media_url'] ?? null,
                        'imageUrl' => $article['image'],
                        'title' => $article['title'],
                        'mediaClass' => 'aspect-[16/9] w-full object-contain',
                    ])
                </div>

                {{-- Excerpt & Full Content --}}
                <div id="articleBodyWithAds" class="mt-7 text-base leading-relaxed text-slate-800 dark:text-slate-200 sm:text-lg">
                    <p class="mb-6 font-semibold text-slate-900 dark:text-white leading-8 border-l-4 border-emerald-600 pl-4 py-1 bg-emerald-50/50 dark:bg-slate-800/40 rounded-r-lg">
                        {{ $article['excerpt'] }}
                    </p>

                    @if (!empty($article['body']) && $article['body'] !== '...')
                        @php
                            $paragraphs = preg_split('/\R+/u', trim($article['body']), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                        @endphp
                        <div class="space-y-5 text-base sm:text-lg leading-8">
                            @foreach ($paragraphs as $p)
                                <p>{{ $p }}</p>
                            @endforeach
                        </div>
                    @else
                        <div class="space-y-4 text-base leading-8">
                            <p>सहकारी क्षेत्रमा वित्तीय अनुशासन र सुशासन प्रवर्द्धन गर्न सामूहिक उत्तरदायित्व र सदस्यहरूको सचेतना अनिवार्य सर्त हो।</p>
                            <p>नियामक निकायहरू, संघ-महासंघ तथा प्रारम्भिक संस्थाहरूले पारदर्शी लेखापरीक्षण र प्रभावकारी तरलता व्यवस्थापनमा जोड दिनुपर्छ।</p>
                        </div>
                    @endif
                </div>

                {{-- Social Media Share & Copy Link --}}
                <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-slate-200 pt-6 dark:border-slate-800">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">यो समाचार सेयर गर्नुहोस्:</span>
                    <div class="flex items-center gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#1877F2] text-white hover:opacity-90 shadow-sm" title="Facebook मा सेयर गर्नुहोस्">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14 8.5V6.74c0-.78.52-1.29 1.3-1.29h1.7V1.1h-2.92C9.9 1.1 8.5 2.5 8.5 5.45v3.05H6v3.8h2.5V23h5.5v-10.7H14Z"/></svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($article['title']) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#0f172a] text-white hover:opacity-90 shadow-sm" title="X मा सेयर गर्नुहोस्">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-4.9-6.4L6.7 22H2.6l7.3-8.4L.8 2h6.48l4.46 5.9L18.9 2Zm-1.1 18h1.7L6.33 3.9H4.55L17.8 20Z"/></svg>
                        </a>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($article['title'] . ' ' . url()->current()) }}" target="_blank" rel="noopener noreferrer" class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#25D366] text-white hover:opacity-90 shadow-sm" title="WhatsApp मा पठाउनुहोस्">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.746.953 3.71 1.456 5.711 1.457h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        </a>
                        <button type="button" onclick="navigator.clipboard.writeText(window.location.href); alert('लिङ्क कपी भयो!');" class="flex h-9 items-center gap-1.5 rounded-lg border border-slate-300 bg-slate-50 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            <span>📋</span>
                            <span>लिङ्क कपी</span>
                        </button>
                    </div>
                </div>

                {{-- Comments Section --}}
                <section id="comments" class="mt-12 border-t border-slate-200 pt-8 dark:border-slate-800">
                    <h3 class="text-xl font-black text-slate-900 dark:text-white font-display">
                        पाठक प्रतिक्रिया (Comments: {{ $comments->count() }})
                    </h3>

                    @if (session('success'))
                        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-bold text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Comment Submission Form --}}
                    <form method="POST" action="{{ route('news.comments.store', $article['slug']) }}" class="mt-6 rounded-xl border border-slate-200 bg-slate-50/70 p-5 dark:border-slate-800 dark:bg-slate-800/40 space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="comment-name" class="block text-xs font-bold text-slate-700 dark:text-slate-300">तपाईंको नाम *</label>
                                <input id="comment-name" type="text" name="name" value="{{ old('name') }}" required maxlength="100" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label for="comment-email" class="block text-xs font-bold text-slate-700 dark:text-slate-300">ईमेल (ऐच्छिक)</label>
                                <input id="comment-email" type="email" name="email" value="{{ old('email') }}" maxlength="100" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>
                        </div>

                        <div>
                            <label for="comment-body" class="block text-xs font-bold text-slate-700 dark:text-slate-300">प्रतिक्रिया वा टिप्पणी *</label>
                            <textarea id="comment-body" name="body" rows="3" required maxlength="2000" placeholder="यहाँ आफ्नो मर्यादित टिप्पणी लेख्नुहोस्..." class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">{{ old('body') }}</textarea>
                        </div>

                        <button type="submit" class="rounded-lg bg-[#0d5c3a] px-5 py-2 text-xs font-bold text-white shadow hover:bg-[#166534] transition">
                            टिप्पणी पठाउनुहोस्
                        </button>
                    </form>

                    {{-- Existing Comments List --}}
                    <div class="mt-8 space-y-4">
                        @forelse ($comments as $comment)
                            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-800">
                                <div class="flex items-center justify-between text-xs font-semibold">
                                    <span class="text-emerald-700 dark:text-emerald-400 font-bold">👤 {{ $comment->name }}</span>
                                    <span class="text-slate-400">{{ $comment->created_at?->diffForHumans() }}</span>
                                </div>
                                <p class="mt-2 text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $comment->body }}</p>
                            </div>
                        @empty
                            <p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-xs text-slate-500">
                                अहिलेसम्म कुनै प्रतिक्रिया आएको छैन। पहिलो टिप्पणी तपाईं नै लेख्नुहोस्!
                            </p>
                        @endforelse
                    </div>
                </section>
            </article>

            {{-- Sidebar --}}
            <aside class="space-y-8 xl:sticky xl:top-28 xl:self-start">
                
                {{-- Related Stories --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-slate-900">
                    <h3 class="border-b-2 border-emerald-700 pb-2 text-base font-black text-slate-900 dark:text-white font-display">
                        सम्बन्धित समाचार (Related)
                    </h3>
                    <div class="mt-4 space-y-4">
                        @foreach ($related as $rItem)
                            <div class="group flex gap-3">
                                @include('partials.story-media', [
                                    'mediaType' => $rItem['media_type'] ?? 'image',
                                    'mediaUrl' => $rItem['media_url'] ?? null,
                                    'imageUrl' => $rItem['image'],
                                    'title' => $rItem['title'],
                                    'mediaClass' => 'h-16 w-20 shrink-0 rounded-lg object-cover',
                                ])
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-emerald-700 line-clamp-2">
                                        <a href="{{ route('news.show', $rItem['slug']) }}">{{ $rItem['title'] }}</a>
                                    </h4>
                                    <div class="mt-2 text-[10px]">@include('partials.author-byline', ['authorName' => $rItem['author'], 'authorPhotoUrl' => $rItem['author_photo'] ?? null, 'size' => 'compact'])</div>
                                    <span class="mt-1 block text-[10px] text-slate-500">📅 {{ $rItem['date'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Most Read Stories --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-slate-900">
                    <h2 class="border-b-2 border-emerald-700 pb-2 text-base font-black text-slate-900 dark:text-white font-display flex items-center gap-1.5">
                        <span>🔥</span>
                        <span>Most Read</span>
                    </h2>
                    <div class="mt-4 space-y-3">
                        @foreach ($mostRead as $idx => $mItem)
                            <div class="group flex items-start gap-3 border-b border-slate-100 pb-2.5 last:border-b-0 dark:border-slate-800">
                                <span class="text-lg font-black text-emerald-700 dark:text-emerald-400">#{{ $idx + 1 }}</span>
                                <div>
                                    <h3 class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-emerald-700 line-clamp-2">
                                        <a href="{{ route('news.show', $mItem['slug']) }}">{{ $mItem['title'] }}</a>
                                    </h3>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div data-article-sidebar-ad class="mt-6 flex shrink-0 justify-center">
                        <img src="{{ asset('image/aura-digital-journey.jpg') }}" alt="AURA Tech Solutions - Accelerate Your Digital Journey" class="block h-auto max-w-full w-auto object-contain xl:max-h-[50dvh]">
                    </div>
                </div>

            </aside>

        </div>

        {{-- Section 1: तपाईंलाई मन पर्न सक्छ (6 Related Articles) --}}
        @if (! empty($recommendedForYou))
            <section aria-labelledby="recommended-heading" class="mt-14 border-t border-slate-200 pt-10 dark:border-slate-800">
                <div class="mb-6 grid grid-cols-1 items-center gap-3 sm:grid-cols-[1fr_auto_1fr]">
                    <div class="flex items-center justify-center gap-3 sm:col-start-2">
                        <span class="h-7 w-1.5 rounded-full bg-[#0d5c3a]"></span>
                        <h2 id="recommended-heading" class="font-display text-xl font-extrabold text-[#0f2942] dark:text-white sm:text-2xl">
                            तपाईंलाई मन पर्न सक्छ
                        </h2>
                    </div>
                    <a href="{{ route('category.show', ! empty($article['category_slug']) ? $article['category_slug'] : 'sahakari-samachar') }}"
                       class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#0d5c3a]/25 bg-white px-4 py-1.5 text-xs font-bold text-[#0d5c3a] shadow-sm transition hover:border-[#0d5c3a] hover:bg-[#0d5c3a] hover:text-white dark:border-emerald-400/30 dark:bg-slate-900 dark:text-emerald-300 dark:hover:bg-emerald-700 dark:hover:text-white sm:col-start-3 sm:justify-self-end">
                        <span>सबै हेर्नुहोस् (View All)</span>
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($recommendedForYou as $recItem)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-[#0d5c3a]/40 hover:shadow-md dark:border-white/10 dark:bg-slate-900">
                            <div class="relative block aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-slate-800">
                                @include('partials.story-media', [
                                    'mediaType' => $recItem['media_type'] ?? 'image',
                                    'mediaUrl' => $recItem['media_url'] ?? null,
                                    'imageUrl' => $recItem['image'],
                                    'title' => $recItem['title'],
                                    'loading' => 'lazy',
                                    'mediaClass' => 'h-full w-full object-cover transition duration-300 group-hover:scale-105',
                                ])
                                @if (($recItem['media_type'] ?? 'image') !== 'video')
                                    <a href="{{ route('news.show', $recItem['slug']) }}" aria-label="Open story: {{ $recItem['title'] }}" class="absolute inset-0 z-10"></a>
                                @endif
                                <span class="absolute left-3 top-3 z-20 rounded-full bg-[#0d5c3a]/90 px-2.5 py-1 text-[11px] font-bold text-white shadow-sm backdrop-blur-xs">
                                    {{ $recItem['category'] }}
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col justify-between p-4 sm:p-5">
                                <h3 class="font-display text-base font-bold leading-snug text-slate-900 transition group-hover:text-[#0d5c3a] dark:text-white dark:group-hover:text-emerald-300 line-clamp-2">
                                    <a href="{{ route('news.show', $recItem['slug']) }}">{{ $recItem['title'] }}</a>
                                </h3>

                                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-[11px] text-slate-500 dark:border-slate-800 dark:text-slate-400">
                                    <span class="font-semibold text-slate-700 dark:text-slate-300 truncate max-w-[55%]">✍️ {{ $recItem['author'] }}</span>
                                    <span class="shrink-0">📅 {{ $recItem['date'] }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Section 2: छुटाउनुभयो कि ? (6 Latest/Popular Articles) --}}
        @if (! empty($missedStories))
            <section aria-labelledby="missed-heading" class="mt-14 border-t border-slate-200 pt-10 dark:border-slate-800">
                <div class="mb-6 grid grid-cols-1 items-center gap-3 sm:grid-cols-[1fr_auto_1fr]">
                    <div class="flex items-center justify-center gap-3 sm:col-start-2">
                        <span class="h-7 w-1.5 rounded-full bg-[#F4B942]"></span>
                        <h2 id="missed-heading" class="font-display text-xl font-extrabold text-[#0f2942] dark:text-white sm:text-2xl">
                            छुटाउनुभयो कि ?
                        </h2>
                    </div>
                    <a href="{{ route('search') }}"
                       class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#0f2942]/25 bg-white px-4 py-1.5 text-xs font-bold text-[#0f2942] shadow-sm transition hover:border-[#0f2942] hover:bg-[#0f2942] hover:text-white dark:border-amber-400/30 dark:bg-slate-900 dark:text-amber-300 dark:hover:bg-amber-500 dark:hover:text-slate-950 sm:col-start-3 sm:justify-self-end">
                        <span>सबै हेर्नुहोस् (View All)</span>
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($missedStories as $mStory)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-[#F4B942] hover:shadow-md dark:border-white/10 dark:bg-slate-900">
                            <div class="relative block aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-slate-800">
                                @include('partials.story-media', [
                                    'mediaType' => $mStory['media_type'] ?? 'image',
                                    'mediaUrl' => $mStory['media_url'] ?? null,
                                    'imageUrl' => $mStory['image'],
                                    'title' => $mStory['title'],
                                    'loading' => 'lazy',
                                    'mediaClass' => 'h-full w-full object-cover transition duration-300 group-hover:scale-105',
                                ])
                                @if (($mStory['media_type'] ?? 'image') !== 'video')
                                    <a href="{{ route('news.show', $mStory['slug']) }}" aria-label="Open story: {{ $mStory['title'] }}" class="absolute inset-0 z-10"></a>
                                @endif
                                <span class="absolute left-3 top-3 z-20 rounded-full bg-[#0f2942]/90 px-2.5 py-1 text-[11px] font-bold text-[#F4B942] shadow-sm backdrop-blur-xs">
                                    {{ $mStory['category'] }}
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col justify-between p-4 sm:p-5">
                                <h3 class="font-display text-base font-bold leading-snug text-slate-900 transition group-hover:text-[#0d5c3a] dark:text-white dark:group-hover:text-emerald-300 line-clamp-2">
                                    <a href="{{ route('news.show', $mStory['slug']) }}">{{ $mStory['title'] }}</a>
                                </h3>

                                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-[11px] text-slate-500 dark:border-slate-800 dark:text-slate-400">
                                    <span class="font-semibold text-slate-700 dark:text-slate-300 truncate max-w-[55%]">✍️ {{ $mStory['author'] }}</span>
                                    <span class="shrink-0">📅 {{ $mStory['date'] }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
