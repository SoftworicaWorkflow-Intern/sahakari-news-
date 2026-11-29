<!DOCTYPE html>
<html lang="ne" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $siteSlogan ?? 'नेपालको राष्ट्रिय सहकारी तथा वित्तीय समाचार पोर्टल' }}">
        <link rel="icon" type="image/png" href="{{ asset('image/fev icon.png') }}">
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

        {{-- Top Notification & Info Bar --}}
        @if (! request()->routeIs('admin.*'))
            <div class="border-b border-slate-200/80 bg-slate-900 text-xs text-slate-300">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-3 py-1.5 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        @php($bsDate = \App\Services\BikramSambat::fromGregorian(now()))
                        @if ($showHomepageBikramSambatDate ?? true)
                            <span class="inline-flex items-center gap-1.5 text-amber-400 font-semibold">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                <span>{{ $bsDate['formatted'] ?? '' }}</span>
                            </span>
                            <span class="hidden sm:inline text-slate-500">|</span>
                        @endif
                        <span class="hidden sm:inline text-slate-400">{{ now()->format('l, F j, Y') }}</span>
                    </div>

                    <div class="flex items-center gap-4">
                        {{-- Language Indicator --}}
                        <div class="flex items-center gap-1 rounded bg-slate-800 px-2 py-0.5 text-[11px] font-semibold text-slate-200">
                            <span class="text-emerald-400 font-bold">नेपाली</span>
                            <span class="text-slate-500">/</span>
                            <span class="text-slate-400 hover:text-white cursor-pointer" title="English content available in articles">EN</span>
                        </div>

                        <div class="hidden md:flex items-center gap-3 text-slate-300 text-[11px]">
                            <span>{{ $contactPhone ?? '+९७७-०१-५९०१२३४' }}</span>
                            <span>•</span>
                            <span>{{ $contactEmail ?? 'info@sahakarikhabar.com' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Compact masthead: logo, title, date, social, search --}}
            <header class="border-b border-slate-200 bg-white text-slate-900 dark:border-white/10 dark:bg-[#0b1524] dark:text-[#f8fafc]">
                <div class="mx-auto flex max-w-7xl items-center gap-3 px-3 py-2 sm:gap-4 sm:px-6 lg:px-8">
                    <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-2.5">
                        <img src="{{ asset('image/logo.png') }}" alt="{{ $siteName ?? 'सहकारी खबर' }} logo" class="h-11 w-11 shrink-0 object-contain sm:h-12 sm:w-12">
                        <div class="min-w-0">
                            <div class="truncate text-xl font-extrabold leading-none tracking-tight text-[#0b3d2e] group-hover:text-[#145c43] dark:text-emerald-300 sm:text-2xl">
                                {{ $siteName ?? 'सहकारी खबर' }}
                            </div>
                            <p class="mt-1 hidden truncate text-[11px] font-medium text-slate-500 sm:block dark:text-slate-400">
                                {{ $siteSlogan ?? 'नेपालको राष्ट्रिय सहकारी तथा वित्तीय समाचार पोर्टल' }}
                            </p>
                        </div>
                    </a>

                    <div class="ml-auto flex items-center gap-2 sm:gap-3">
                        @if ($showHomepageBikramSambatDate ?? true)
                            <div class="hidden items-center gap-2 rounded-lg border border-amber-200/80 bg-amber-50 px-2.5 py-1 text-right md:flex dark:border-amber-400/20 dark:bg-amber-400/10">
                                <span class="text-[10px] font-semibold uppercase tracking-wide text-amber-700 dark:text-amber-300">नेपाली मिति</span>
                                <span class="text-sm font-bold text-[#0b1f3a] dark:text-amber-100">{{ $bsDate['formatted'] ?? '' }}</span>
                            </div>
                        @endif

                        <div aria-label="Social media" class="hidden items-center gap-1 sm:flex">
                            <a href="{{ $facebookUrl ?? 'https://www.facebook.com/' }}" target="_blank" rel="noopener noreferrer" title="Facebook" aria-label="Facebook" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#1877F2] text-white transition hover:brightness-110">
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M14 8.5V6.74c0-.78.52-1.29 1.3-1.29h1.7V1.1h-2.92C9.9 1.1 8.5 2.5 8.5 5.45v3.05H6v3.8h2.5V23h5.5v-10.7H14Z"/></svg>
                            </a>
                            <a href="{{ $twitterUrl ?? 'https://x.com/' }}" target="_blank" rel="noopener noreferrer" title="X" aria-label="X" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#0b1f3a] text-white transition hover:brightness-125">
                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-4.9-6.4L6.7 22H2.6l7.3-8.4L.8 2h6.48l4.46 5.9L18.9 2Zm-1.1 18h1.7L6.33 3.9H4.55L17.8 20Z"/></svg>
                            </a>
                            <a href="{{ $youtubeUrl ?? 'https://www.youtube.com/' }}" target="_blank" rel="noopener noreferrer" title="YouTube" aria-label="YouTube" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FF0000] text-white transition hover:brightness-110">
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M21.6 7.2a2.78 2.78 0 0 0-1.96-1.96C17.9 4.5 12 4.5 12 4.5s-5.9 0-7.64.74A2.78 2.78 0 0 0 2.4 7.2 28.9 28.9 0 0 0 1.66 12c0 1.6.25 3.2.74 4.8a2.78 2.78 0 0 0 1.96 1.96c1.74.74 7.64.74 7.64.74s5.9 0 7.64-.74a2.78 2.78 0 0 0 1.96-1.96c.49-1.6.74-3.2.74-4.8 0-1.6-.25-3.2-.74-4.8ZM10 15.2V8.8l5.5 3.2L10 15.2Z"/></svg>
                            </a>
                        </div>

                        <form action="{{ route('search') }}" method="GET" class="hidden items-center sm:flex">
                            <label for="header-search" class="sr-only">समाचार खोज्नुहोस्</label>
                            <div class="flex h-9 items-center rounded-full border border-slate-200 bg-slate-50 pl-3 pr-1 dark:border-slate-700 dark:bg-slate-800">
                                <svg class="h-3.5 w-3.5 text-[#0d5c3a]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                                <input id="header-search" type="search" name="q" placeholder="खोज्नुहोस्" class="w-28 bg-transparent px-2 text-xs text-slate-800 outline-none placeholder:text-slate-400 lg:w-40 dark:text-slate-100">
                                <button type="submit" class="rounded-full bg-[#0b1f3a] px-2.5 py-1 text-[11px] font-bold text-white hover:bg-[#123056]">खोज</button>
                            </div>
                        </form>

                        <a href="{{ route('search') }}" class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 text-slate-700 sm:hidden dark:border-slate-700 dark:text-slate-200" aria-label="खोज्नुहोस्">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                        </a>

                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="hidden h-9 items-center rounded-full bg-[#0d5c3a] px-3 text-xs font-bold text-white hover:bg-[#166534] sm:inline-flex">ड्यासबोर्ड</a>
                        @else
                            <a href="{{ route('login') }}" class="hidden h-9 items-center rounded-full bg-[#0d5c3a] px-3 text-xs font-bold text-white hover:bg-[#166534] sm:inline-flex">Login</a>
                        @endauth

                        <button type="button" data-mobile-toggle aria-expanded="false" aria-controls="mobileDrawer" aria-label="Toggle navigation menu" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-[#0b1f3a] lg:hidden dark:border-slate-700 dark:text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                    </div>
                </div>
            </header>

            {{-- Sticky Main Navigation Bar (Deep Green / Dark Blue Theme) --}}
            <nav class="sticky top-0 z-40 bg-[#0b1f3a] text-white shadow-md">
                <div class="mx-auto flex max-w-7xl items-center px-2 sm:px-4 lg:px-6">
                    <div class="hidden lg:flex w-full items-stretch justify-between text-[13px] font-semibold">
                        {{-- 1. Home --}}
                        <a href="{{ route('home') }}" class="flex items-center gap-1.5 px-3 py-3 transition hover:text-amber-300 {{ request()->routeIs('home') ? 'bg-black/20 text-amber-300' : '' }}">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            <span>गृहपृष्ठ</span>
                        </a>

                        {{-- 2. मुख्य समाचार --}}
                        <a href="{{ route('category.show', 'mukhy-samachar') }}" class="px-3 py-3 transition hover:text-amber-300 {{ request()->is('category/mukhy-samachar*') ? 'bg-black/20 text-amber-300' : '' }}">
                            मुख्य समाचार
                        </a>

                        {{-- 3. सहकारी समाचार (Dropdown) --}}
                        <div class="group relative">
                            <a href="{{ route('category.show', 'sahakari-samachar') }}" class="flex items-center gap-1 px-3 py-3 transition hover:text-amber-300 {{ request()->is('category/sahakari-samachar*') ? 'bg-black/20 text-amber-300' : '' }}">
                                <span>सहकारी समाचार</span>
                                <svg class="h-3 w-3 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.03l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.05Z"/></svg>
                            </a>
                            <div class="absolute left-0 top-full hidden min-w-56 rounded-b-xl border border-slate-200 bg-white py-2 text-xs font-semibold text-slate-800 shadow-xl group-hover:block dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                                <a href="{{ route('category.show', 'sahakari-samachar') }}" class="block px-4 py-2 hover:bg-emerald-50 hover:text-emerald-800 dark:hover:bg-slate-800">सहकारी संस्थागत समाचार</a>
                                <a href="{{ route('category.show', 'bachat-rin') }}" class="block px-4 py-2 hover:bg-emerald-50 hover:text-emerald-800 dark:hover:bg-slate-800">बचत तथा ऋण सहकारी</a>
                                <a href="{{ route('category.show', 'sahakari-niti-niyam') }}" class="block px-4 py-2 hover:bg-emerald-50 hover:text-emerald-800 dark:hover:bg-slate-800">सहकारी अभियान र समस्या समाधान</a>
                            </div>
                        </div>

                        {{-- 4. आर्थिक समाचार (Dropdown) --}}
                        <div class="group relative">
                            <a href="{{ route('category.show', 'aarthik-samachar') }}" class="flex items-center gap-1 px-3 py-3 transition hover:text-amber-300 {{ request()->is('category/aarthik-samachar*') ? 'bg-black/20 text-amber-300' : '' }}">
                                <span>आर्थिक समाचार</span>
                                <svg class="h-3 w-3 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.03l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.05Z"/></svg>
                            </a>
                            <div class="absolute left-0 top-full hidden min-w-52 rounded-b-xl border border-slate-200 bg-white py-2 text-xs font-semibold text-slate-800 shadow-xl group-hover:block dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                                <a href="{{ route('category.show', 'banking-samachar') }}" class="block px-4 py-2 hover:bg-emerald-50 hover:text-emerald-800 dark:hover:bg-slate-800">बैंकिङ तथा वित्तीय बजार</a>
                                <a href="{{ route('category.show', 'aarthik-samachar') }}" class="block px-4 py-2 hover:bg-emerald-50 hover:text-emerald-800 dark:hover:bg-slate-800">ब्याजदर तथा मौद्रिक नीति</a>
                            </div>
                        </div>

                        {{-- 5. नीति तथा नियम --}}
                        <a href="{{ route('category.show', 'sahakari-niti-niyam') }}" class="px-3 py-3 transition hover:text-amber-300 {{ request()->is('category/sahakari-niti-niyam*') ? 'bg-black/20 text-amber-300' : '' }}">
                            नीति तथा नियम
                        </a>

                        {{-- 6. सहकारी शिक्षा --}}
                        <a href="{{ route('category.show', 'sahakari-shiksha') }}" class="px-3 py-3 transition hover:text-amber-300 {{ request()->is('category/sahakari-shiksha*') ? 'bg-black/20 text-amber-300' : '' }}">
                            सहकारी शिक्षा
                        </a>

                        <div class="group relative">
                            @php($moreActive = request()->is('category/bichar-bishleshan*', 'category/safalta-katha*', 'category/sarkari-suchana*') || request()->routeIs('gallery'))
                            <button type="button" class="flex h-full items-center gap-1 px-2.5 py-2.5 transition hover:text-amber-300 {{ $moreActive ? 'bg-black/25 text-amber-300' : '' }}" aria-haspopup="true">
                                <span>थप विषयहरू</span>
                                <svg class="h-3 w-3 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.03l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.05Z"/></svg>
                            </button>
                            <div class="invisible absolute left-0 top-full z-50 min-w-56 translate-y-1 rounded-b-xl border border-slate-200 bg-white py-2 text-xs font-semibold text-slate-800 opacity-0 shadow-xl transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                                <a href="{{ route('category.show', 'bichar-bishleshan') }}" class="block px-4 py-2.5 hover:bg-amber-50 hover:text-[#0b1f3a] dark:hover:bg-slate-800">विचार तथा विश्लेषण</a>
                                <a href="{{ route('category.show', 'safalta-katha') }}" class="block px-4 py-2.5 hover:bg-amber-50 hover:text-[#0b1f3a] dark:hover:bg-slate-800">सफलता कथा</a>
                                <a href="{{ route('category.show', 'sarkari-suchana') }}" class="block px-4 py-2.5 hover:bg-amber-50 hover:text-[#0b1f3a] dark:hover:bg-slate-800">सूचना तथा कार्यक्रम</a>
                                <a href="{{ route('gallery') }}" class="block px-4 py-2.5 hover:bg-amber-50 hover:text-[#0b1f3a] dark:hover:bg-slate-800">फोटो ग्यालरी</a>
                            </div>
                        </div>

                        {{-- 11. हाम्रो बारेमा --}}
                        <a href="{{ route('about') }}" class="px-3 py-3 transition hover:text-amber-300 {{ request()->routeIs('about') ? 'bg-black/20 text-amber-300' : '' }}">
                            हाम्रो बारेमा
                        </a>

                        {{-- 12. सम्पर्क --}}
                        <a href="{{ route('contact') }}" class="px-3 py-3 transition hover:text-amber-300 {{ request()->routeIs('contact') ? 'bg-black/20 text-amber-300' : '' }}">
                            सम्पर्क
                        </a>
                    </div>
                </div>

                {{-- Mobile Navigation Drawer --}}
                <div id="mobileDrawer" class="hidden max-h-[75vh] overflow-y-auto border-t border-white/10 bg-[#081628] px-3 py-3 lg:hidden">
                    <div class="flex flex-col text-sm font-semibold">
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
            <footer class="border-t border-slate-200 bg-slate-900 text-slate-300 dark:border-white/10 dark:bg-[#070d14]">
                <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                        {{-- Col 1: About & Generic Branding --}}
                        <div>
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white shadow">
                                    <svg class="h-6 w-6 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                </div>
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
