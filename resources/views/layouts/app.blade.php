<!DOCTYPE html>
<html lang="ne" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $siteSlogan ?? 'नेपालको राष्ट्रिय सहकारी तथा वित्तीय समाचार पोर्टल' }}">
        <link rel="icon" type="image/png" href="{{ asset('image/fev icon.png') }}?v=20261201-2">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=20261201-2">
        <title>@yield('title', ($siteName ?? 'सहकारी खबर') . ' | ' . ($siteSlogan ?? 'राष्ट्रिय सहकारी तथा वित्तीय समाचार'))</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        
        {{-- In production, Vite assets are served from the compiled build manifest. --}}
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            @keyframes marquee {
                0% { transform: translateX(0%); }
                100% { transform: translateX(-50%); }
            }
        </style>
    </head>
    <body class="bg-[#f8fafc] text-[#0f172a] antialiased transition-colors duration-300 dark:bg-[#0b131e] dark:text-[#f1f5f9]">

        @if (! request()->routeIs('admin.*'))
            {{-- Top Info Bar --}}
            <div class="border-b border-emerald-950/50 bg-gradient-to-r from-[#0d5c3a] via-[#104b32] to-[#0f2942] text-xs text-white/90">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-3 py-1.5 sm:px-6 lg:px-8">
                    <span class="font-medium text-amber-200/95">{{ now()->format('l, F j, Y') }}</span>
                    <div class="ml-auto hidden items-center justify-end gap-3 text-[11px] text-white/85 md:flex">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-[#F4B942]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            <span>{{ $contactPhone ?? '+९७७-०१-५९०१२३४' }}</span>
                        </span>
                        <span class="text-white/40">•</span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-[#F4B942]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            <span>{{ $contactEmail ?? 'contact@sahakarikhabar.com' }}</span>
                        </span>
                    </div>
                </div>
            </div>

            {{-- Compact Masthead: Logo, Social, Ads & Mobile Toggle --}}
            <header class="border-b border-slate-200/90 bg-white text-slate-900 dark:border-white/10 dark:bg-[#0b1524] dark:text-[#f8fafc]">
                <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-3 py-2 sm:gap-4 sm:px-6 lg:px-8">
                    <a href="{{ route('home') }}" class="group flex shrink-0 items-center">
                        @php($siteLogoPath = $siteLogo ?? 'image/logo.png')
                        @php($resolvedSiteLogo = str_starts_with($siteLogoPath, 'http') ? $siteLogoPath : asset(ltrim($siteLogoPath, '/')).'?v=20261201-2')
                        <img src="{{ $resolvedSiteLogo }}" alt="{{ $siteName ?? 'सहकारी खबर' }}" class="h-12 w-auto max-w-[260px] object-contain object-left sm:h-14 sm:max-w-[320px] md:h-16 md:max-w-[380px]">
                    </a>

                    <div class="ml-auto flex items-center gap-2.5 sm:gap-3">
                        <div aria-label="Social media" class="hidden items-center gap-1.5 sm:flex">
                            <a href="{{ $facebookUrl ?? 'https://www.facebook.com/' }}" target="_blank" rel="noopener noreferrer" title="Facebook" aria-label="Facebook" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#1877F2] text-white shadow-sm ring-1 ring-black/5 transition duration-200 hover:-translate-y-0.5 hover:ring-2 hover:ring-[#F4B942]">
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M14 8.5V6.74c0-.78.52-1.29 1.3-1.29h1.7V1.1h-2.92C9.9 1.1 8.5 2.5 8.5 5.45v3.05H6v3.8h2.5V23h5.5v-10.7H14Z"/></svg>
                            </a>
                            <a href="{{ $twitterUrl ?? 'https://x.com/' }}" target="_blank" rel="noopener noreferrer" title="X" aria-label="X" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#0b1f3a] text-white shadow-sm ring-1 ring-black/5 transition duration-200 hover:-translate-y-0.5 hover:ring-2 hover:ring-[#F4B942]">
                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-4.9-6.4L6.7 22H2.6l7.3-8.4L.8 2h6.48l4.46 5.9L18.9 2Zm-1.1 18h1.7L6.33 3.9H4.55L17.8 20Z"/></svg>
                            </a>
                            <a href="{{ $youtubeUrl ?? 'https://www.youtube.com/' }}" target="_blank" rel="noopener noreferrer" title="YouTube" aria-label="YouTube" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FF0000] text-white shadow-sm ring-1 ring-black/5 transition duration-200 hover:-translate-y-0.5 hover:ring-2 hover:ring-[#F4B942]">
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M21.6 7.2a2.78 2.78 0 0 0-1.96-1.96C17.9 4.5 12 4.5 12 4.5s-5.9 0-7.64.74A2.78 2.78 0 0 0 2.4 7.2 28.9 28.9 0 0 0 1.66 12c0 1.6.25 3.2.74 4.8a2.78 2.78 0 0 0 1.96 1.96c1.74.74 7.64.74 7.64.74s5.9 0 7.64-.74a2.78 2.78 0 0 0 1.96-1.96c.49-1.6.74-3.2.74-4.8 0-1.6-.25-3.2-.74-4.8ZM10 15.2V8.8l5.5 3.2L10 15.2Z"/></svg>
                            </a>
                        </div>

                        @if (! ($showHomepageBikramSambatDate ?? true))
                            <div class="hidden min-w-0 max-w-md flex-1 lg:block">
                                @include('partials.advertisement-placement', [
                                    'advertisements' => $homepageHeaderAdvertisements ?? collect(),
                                    'limit' => 2,
                                    'containerClass' => 'grid w-full grid-cols-1 gap-2 sm:grid-cols-2 sm:gap-3',
                                    'placementPosition' => 'header',
                                ])
                            </div>
                        @endif

                        <button type="button" data-mobile-toggle aria-expanded="false" aria-controls="mobileDrawer" aria-label="Toggle navigation menu" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-[#0b1f3a] transition hover:border-[#0d5c3a] hover:bg-[#0d5c3a] hover:text-white lg:hidden dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                    </div>
                </div>
            </header>

            {{-- Sticky Main Navigation Bar (Deep Green / Dark Blue / Gold Theme) --}}
            <nav class="sticky top-0 z-40 border-b-2 border-[#F4B942]/85 bg-gradient-to-r from-[#0d5c3a] via-[#104b32] to-[#0f2942] text-white shadow-md">
                <div class="mx-auto flex max-w-7xl items-center gap-2 px-3 sm:px-6 lg:px-8">
                    <div class="hidden min-w-0 flex-1 items-stretch justify-start text-[13px] font-semibold lg:flex">
                        {{-- 1. Home --}}
                        <a href="{{ route('home') }}" class="flex items-center gap-1.5 whitespace-nowrap px-2.5 py-2.5 text-white/95 transition duration-150 hover:bg-white/10 hover:text-[#F4B942] {{ request()->routeIs('home') ? 'bg-black/25 text-[#F4B942]' : '' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            <span>गृहपृष्ठ</span>
                        </a>

                        {{-- 2. मुख्य समाचार --}}
                        <a href="{{ route('category.show', 'mukhy-samachar') }}" class="whitespace-nowrap px-2.5 py-2.5 text-white/95 transition duration-150 hover:bg-white/10 hover:text-[#F4B942] {{ request()->is('category/mukhy-samachar*') ? 'bg-black/25 text-[#F4B942]' : '' }}">
                            मुख्य समाचार
                        </a>

                        <a href="{{ route('category.show', 'sahakari-samachar') }}" class="whitespace-nowrap px-2.5 py-2.5 text-white/95 transition duration-150 hover:bg-white/10 hover:text-[#F4B942] {{ request()->is('category/sahakari-samachar*') ? 'bg-black/25 text-[#F4B942]' : '' }}">
                            सहकारी समाचार
                        </a>

                        <a href="{{ route('category.show', 'aarthik-samachar') }}" class="whitespace-nowrap px-2.5 py-2.5 text-white/95 transition duration-150 hover:bg-white/10 hover:text-[#F4B942] {{ request()->is('category/aarthik-samachar*') ? 'bg-black/25 text-[#F4B942]' : '' }}">
                            आर्थिक समाचार
                        </a>

                        {{-- 5. नीति तथा नियम --}}
                        <a href="{{ route('category.show', 'sahakari-niti-niyam') }}" class="whitespace-nowrap px-2.5 py-2.5 text-white/95 transition duration-150 hover:bg-white/10 hover:text-[#F4B942] {{ request()->is('category/sahakari-niti-niyam*') ? 'bg-black/25 text-[#F4B942]' : '' }}">
                            नीति तथा नियम
                        </a>

                        {{-- 6. सहकारी शिक्षा --}}
                        <a href="{{ route('category.show', 'sahakari-shiksha') }}" class="whitespace-nowrap px-2.5 py-2.5 text-white/95 transition duration-150 hover:bg-white/10 hover:text-[#F4B942] {{ request()->is('category/sahakari-shiksha*') ? 'bg-black/25 text-[#F4B942]' : '' }}">
                            सहकारी शिक्षा
                        </a>

                        <div class="group relative">
                            @php($moreActive = request()->is('category/bichar-bishleshan*', 'category/safalta-katha*', 'category/sarkari-suchana*') || request()->routeIs('gallery'))
                            <button type="button" class="flex h-full items-center gap-1 whitespace-nowrap px-2.5 py-2.5 text-white/95 transition duration-150 hover:bg-white/10 hover:text-[#F4B942] {{ $moreActive ? 'bg-black/25 text-[#F4B942]' : '' }}" aria-haspopup="true">
                                <span>थप विषयहरू</span>
                                <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.03l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.05Z"/></svg>
                            </button>
                            <div class="invisible absolute left-0 top-full z-50 min-w-52 translate-y-1 rounded-b-xl border border-slate-200 border-t-2 border-t-[#F4B942] bg-white py-1.5 text-xs font-semibold text-slate-800 opacity-0 shadow-xl transition duration-150 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                                <a href="{{ route('category.show', 'bichar-bishleshan') }}" class="block px-4 py-2 transition hover:bg-amber-50 hover:text-[#0d5c3a] dark:hover:bg-slate-800">विचार तथा विश्लेषण</a>
                                <a href="{{ route('category.show', 'safalta-katha') }}" class="block px-4 py-2 transition hover:bg-amber-50 hover:text-[#0d5c3a] dark:hover:bg-slate-800">सफलता कथा</a>
                                <a href="{{ route('category.show', 'sarkari-suchana') }}" class="block px-4 py-2 transition hover:bg-amber-50 hover:text-[#0d5c3a] dark:hover:bg-slate-800">सूचना तथा कार्यक्रम</a>
                                <a href="{{ route('gallery') }}" class="block px-4 py-2 transition hover:bg-amber-50 hover:text-[#0d5c3a] dark:hover:bg-slate-800">फोटो ग्यालरी</a>
                            </div>
                        </div>

                        {{-- 11. हाम्रो बारेमा --}}
                        <a href="{{ route('about') }}" class="whitespace-nowrap px-2.5 py-2.5 text-white/95 transition duration-150 hover:bg-white/10 hover:text-[#F4B942] {{ request()->routeIs('about') ? 'bg-black/25 text-[#F4B942]' : '' }}">
                            हाम्रो बारेमा
                        </a>

                        {{-- 12. सम्पर्क --}}
                        <a href="{{ route('contact') }}" class="whitespace-nowrap px-2.5 py-2.5 text-white/95 transition duration-150 hover:bg-white/10 hover:text-[#F4B942] {{ request()->routeIs('contact') ? 'bg-black/25 text-[#F4B942]' : '' }}">
                            सम्पर्क
                        </a>
                    </div>

                    <div class="ml-auto hidden shrink-0 items-center justify-end gap-2 py-1.5 lg:flex">
                        <form action="{{ route('search') }}" method="GET" class="flex items-center">
                            <label for="header-search" class="sr-only">समाचार खोज्नुहोस्</label>
                            <div class="flex h-8 items-center rounded-full border border-white/20 bg-white/10 pl-3 pr-1 transition focus-within:border-[#F4B942] focus-within:bg-white/15">
                                <svg class="h-3.5 w-3.5 shrink-0 text-[#F4B942]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                                <input id="header-search" type="search" name="q" placeholder="खोज्नुहोस्..." class="w-24 bg-transparent px-2 text-xs text-white outline-none placeholder:text-white/70 xl:w-32">
                                <button type="submit" class="rounded-full bg-[#F4B942] px-3 py-1 text-[11px] font-bold text-[#0b1f3a] shadow-sm transition hover:bg-[#f7c85c]">खोज</button>
                            </div>
                        </form>
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex h-8 items-center rounded-full bg-[#F4B942] px-3.5 text-xs font-bold text-[#0b1f3a] shadow-sm transition hover:bg-[#f7c85c]">ड्यासबोर्ड</a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex h-8 items-center rounded-full bg-[#F4B942] px-3.5 text-xs font-bold text-[#0b1f3a] shadow-sm transition hover:bg-[#f7c85c]">Login</a>
                        @endauth
                    </div>
                </div>

                {{-- Mobile Navigation Drawer --}}
                <div id="mobileDrawer" class="hidden max-h-[75vh] overflow-auto border-t border-white/10 bg-gradient-to-b from-[#0d5c3a] to-[#0f2942] px-3 py-3 lg:hidden">
                    <div class="flex flex-col text-sm font-semibold">
                        <form action="{{ route('search') }}" method="GET" class="mb-2 flex items-center">
                            <label for="mobile-search" class="sr-only">समाचार खोज्नुहोस्</label>
                            <input id="mobile-search" type="search" name="q" placeholder="खोज्नुहोस्" class="h-9 flex-1 rounded-l-full bg-white/10 px-3 text-xs text-white outline-none placeholder:text-slate-300">
                            <button type="submit" class="h-9 rounded-r-full bg-[#F4B942] px-3 text-xs font-bold text-[#0b1f3a]">खोज</button>
                        </form>
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="mb-2 rounded-lg bg-[#F4B942] px-3 py-2.5 text-center text-[#0b1f3a]">ड्यासबोर्ड</a>
                        @else
                            <a href="{{ route('login') }}" class="mb-2 rounded-lg bg-[#F4B942] px-3 py-2.5 text-center text-[#0b1f3a]">Login</a>
                        @endauth
                        <a href="{{ route('home') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">गृहपृष्ठ</a>
                        <a href="{{ route('category.show', 'mukhy-samachar') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">मुख्य समाचार</a>
                        <a href="{{ route('category.show', 'sahakari-samachar') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">सहकारी समाचार</a>
                        <a href="{{ route('category.show', 'aarthik-samachar') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">आर्थिक समाचार</a>
                        <a href="{{ route('category.show', 'sahakari-niti-niyam') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">नीति तथा नियम</a>
                        <a href="{{ route('category.show', 'sahakari-shiksha') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">सहकारी शिक्षा</a>
                        <p class="mt-2 px-3 pt-2 text-[11px] font-bold uppercase tracking-wider text-amber-300">थप विषयहरू</p>
                        <a href="{{ route('category.show', 'bichar-bishleshan') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">विचार तथा विश्लेषण</a>
                        <a href="{{ route('category.show', 'safalta-katha') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">सफलता कथा</a>
                        <a href="{{ route('category.show', 'sarkari-suchana') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">सूचना तथा कार्यक्रम</a>
                        <a href="{{ route('gallery') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">फोटो ग्यालरी</a>
                        <a href="{{ route('about') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">हाम्रो बारेमा</a>
                        <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10 hover:text-amber-300">सम्पर्क</a>
                    </div>
                </div>
            </nav>

            {{-- Breaking News Ticker (Homepage only) --}}
            @if (request()->routeIs('home'))
                @include('partials.breaking-news')
            @endif
        @endif

        {{-- Main Page Content --}}
        <main>
            @yield('content')
        </main>

        {{-- Professional Footer --}}
        @if (! request()->routeIs('admin.*'))
            <footer class="border-t border-emerald-900/60 bg-gradient-to-br from-[#0d5c3a] via-[#0f3a2a] to-[#0f2942] text-slate-300 dark:border-white/10">
                <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                        {{-- Col 1: About & Generic Branding --}}
                        <div>
                            <div class="flex items-center gap-2.5">
                                <img src="{{ asset('image/fev icon.png') }}" alt="{{ $siteName ?? 'सहकारी खबर' }}" class="h-11 w-11 rounded-full bg-white p-0.5 object-contain shadow">
                                <span class="text-xl font-black text-white font-display">{{ $siteName ?? 'सहकारी खबर' }}</span>
                            </div>
                            <p class="mt-4 text-xs leading-relaxed text-slate-400">
                                {{ $footerAbout ?? 'सहकारी क्षेत्रको सुदृढीकरण, पारदर्शी वित्तीय प्रणाली, सदस्य अधिकारको संरक्षण र आर्थिक सशक्तीकरणका लागि समर्पित व्यावसायिक समाचार तथा सूचना माध्यम।' }}
                            </p>
                            <div class="mt-5 flex items-center gap-2.5">
                                <a href="{{ $facebookUrl ?? 'https://www.facebook.com/' }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-800 text-white hover:bg-[#1877F2] transition">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14 8.5V6.74c0-.78.52-1.29 1.3-1.29h1.7V1.1h-2.92C9.9 1.1 8.5 2.5 8.5 5.45v3.05H6v3.8h2.5V23h5.5v-10.7H14Z"/></svg>
                                </a>
                                <a href="{{ $twitterUrl ?? 'https://x.com/' }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-800 text-white hover:bg-slate-700 transition">
                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-4.9-6.4L6.7 22H2.6l7.3-8.4L.8 2h6.48l4.46 5.9L18.9 2Zm-1.1 18h1.7L6.33 3.9H4.55L17.8 20Z"/></svg>
                                </a>
                                <a href="{{ $youtubeUrl ?? 'https://www.youtube.com/' }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-800 text-white hover:bg-red-600 transition">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M21.6 7.2a2.78 2.78 0 0 0-1.96-1.96C17.9 4.5 12 4.5 12 4.5s-5.9 0-7.64.74A2.78 2.78 0 0 0 2.4 7.2 28.9 28.9 0 0 0 1.66 12c0 1.6.25 3.2.74 4.8a2.78 2.78 0 0 0 1.96 1.96c1.74.74 7.64.74 7.64.74s5.9 0 7.64-.74a2.78 2.78 0 0 0 1.96-1.96c.49-1.6.74-3.2.74-4.8 0-1.6-.25-3.2-.74-4.8ZM10 15.2V8.8l5.5 3.2L10 15.2Z"/></svg>
                                </a>
                            </div>
                        </div>

                        {{-- Col 2: Important Sections --}}
                        <div>
                            <h4 class="text-sm font-bold uppercase tracking-wider text-amber-400">प्रमुख खण्डहरू</h4>
                            <ul class="mt-4 space-y-2 text-xs font-medium">
                                <li><a href="{{ route('category.show', 'mukhy-samachar') }}" class="hover:text-amber-300">मुख्य समाचार</a></li>
                                <li><a href="{{ route('category.show', 'sahakari-samachar') }}" class="hover:text-amber-300">सहकारी अभियान र गतिविधि</a></li>
                                <li><a href="{{ route('category.show', 'bachat-rin') }}" class="hover:text-amber-300">बचत तथा ऋण सहकारी</a></li>
                                <li><a href="{{ route('category.show', 'aarthik-samachar') }}" class="hover:text-amber-300">आर्थिक तथा वित्तीय समाचार</a></li>
                                <li><a href="{{ route('category.show', 'sahakari-niti-niyam') }}" class="hover:text-amber-300">नीति, ऐन तथा निर्देशिका</a></li>
                                <li><a href="{{ route('category.show', 'safalta-katha') }}" class="hover:text-amber-300">उद्यमशीलता र सफलता कथा</a></li>
                            </ul>
                        </div>

                        {{-- Col 3: Institutional & Legal Links --}}
                        <div>
                            <h4 class="text-sm font-bold uppercase tracking-wider text-amber-400">जानकारी तथा नीति</h4>
                            <ul class="mt-4 space-y-2 text-xs font-medium">
                                <li><a href="{{ route('about') }}" class="hover:text-amber-300">हाम्रो बारेमा (About Us)</a></li>
                                <li><a href="{{ route('editorial.policy') }}" class="hover:text-amber-300">सम्पादकीय नीति (Editorial Policy)</a></li>
                                <li><a href="{{ route('advertise') }}" class="hover:text-amber-300">विज्ञापन सेवा (Advertise With Us)</a></li>
                                <li><a href="{{ route('privacy') }}" class="hover:text-amber-300">गोपनीयता नीति (Privacy Policy)</a></li>
                                <li><a href="{{ route('terms') }}" class="hover:text-amber-300">नियम तथा सर्तहरू (Terms & Conditions)</a></li>
                                <li><a href="{{ route('contact') }}" class="hover:text-amber-300">सम्पर्क (Contact Us)</a></li>
                            </ul>
                        </div>

                        {{-- Col 4: Contact Information --}}
                        <div>
                            <h4 class="text-sm font-bold uppercase tracking-wider text-amber-400">सम्पर्क कार्यालय</h4>
                            <div class="mt-4 space-y-2.5 text-xs text-slate-400">
                                <p class="flex items-start gap-2">
                                    <svg class="h-4 w-4 shrink-0 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>{{ $contactAddress ?? 'काठमाडौं, नेपाल' }}</span>
                                </p>
                                <p class="flex items-center gap-2">
                                    <svg class="h-4 w-4 shrink-0 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    <span>{{ $contactPhone ?? '+९७७-०१-५९०१२३४' }}</span>
                                </p>
                                <p class="flex items-center gap-2">
                                    <svg class="h-4 w-4 shrink-0 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                    <span>{{ $contactEmail ?? 'contact@sahakarikhabar.com' }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 border-t border-slate-800 pt-6 text-center text-xs text-slate-500">
                        <p>© {{ now()->year }} {{ $siteName ?? 'सहकारी खबर' }} ({{ $siteNameEn ?? 'Sahakari Khabar' }}). सर्वाधिकार सुरक्षित। All rights reserved.</p>
                    </div>
                </div>
            </footer>
        @endif

        {{-- Mobile Menu Toggle Script --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toggle = document.querySelector('[data-mobile-toggle]');
                const drawer = document.getElementById('mobileDrawer');
                if (toggle && drawer) {
                    toggle.addEventListener('click', function() {
                        const open = drawer.classList.toggle('hidden') === false;
                        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                    });
                }
            });
        </script>
        @stack('scripts')
    </body>
</html>
