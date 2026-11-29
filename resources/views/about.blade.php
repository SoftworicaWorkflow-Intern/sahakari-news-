@extends('layouts.app')

@section('title', 'हाम्रो बारेमा (About Us) | ' . ($siteName ?? 'सहकारी खबर'))

@section('content')
<section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="mb-10 text-center">
        <span class="rounded-full bg-emerald-100 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
            About Us
        </span>
        <h1 class="mt-3 font-display text-3xl font-black text-[#0d5c3a] dark:text-emerald-400 sm:text-4xl">
            {{ $siteName ?? 'सहकारी खबर' }}को परिचय र उद्देश्य
        </h1>
        <p class="mt-2 text-sm text-slate-500">
            {{ $siteSlogan ?? 'नेपालको राष्ट्रिय सहकारी तथा वित्तीय समाचार पोर्टल' }}
        </p>
    </div>

    <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm dark:border-white/10 dark:bg-slate-900">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white font-display mb-3">हाम्रो अभियान</h2>
            <p class="text-sm leading-8 text-slate-700 dark:text-slate-300">
                {{ $aboutContent ?? 'सहकारी खबर नेपालको सहकारी आन्दोलन, बचत तथा ऋण प्रणाली, ग्रामीण अर्थतन्त्र र वित्तीय साक्षरताका विषयमा तथ्यपरक र निष्पक्ष समाचार सम्प्रेषण गर्ने उद्देश्यले स्थापित डिजिटल समाचार माध्यम हो। हामी समुदायमा आधारित स्वावलम्बी अर्थतन्त्र र सदस्य अधिकारको संरक्षणमा समर्पित छौँ।' }}
            </p>
            <p class="mt-4 text-sm leading-8 text-slate-700 dark:text-slate-300">
                सहकारी क्षेत्रका ७३ लाखभन्दा बढी सदस्य, हजारौँ सञ्चालक तथा कर्मचारी र नियामक निकायहरूबीच विश्वस्त सूचना पुलको रूपमा हामी निरन्तर क्रियाशील छौँ।
            </p>
        </div>

        <div class="rounded-3xl bg-gradient-to-tr from-[#0d5c3a] via-[#166534] to-[#0f2942] p-8 text-white shadow-md flex flex-col justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Our Vision</span>
                <h3 class="mt-3 font-display text-2xl font-bold">समृद्ध र सुशासित सहकारी अभियान</h3>
                <p class="mt-3 text-xs leading-relaxed text-slate-200">
                    पारदर्शी वित्तीय प्रणाली, उच्च नैतिक सुशासन र उद्यमशीलतामार्फत आत्मनिर्भर राष्ट्रिय अर्थतन्त्र निर्माणमा सहजीकरण गर्नु हाम्रो मुख्य लक्ष्य हो।
                </p>
            </div>
            <div class="mt-6 border-t border-white/20 pt-4 text-xs text-amber-200">
                स्वावलम्बन, पारस्परिकता र आर्थिक प्रजातन्त्र
            </div>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        @foreach($stats as $stat)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm dark:border-white/10 dark:bg-slate-900">
                <div class="text-3xl font-black text-[#0d5c3a] dark:text-emerald-400 font-display">{{ $stat['value'] }}</div>
                <div class="mt-2 text-xs font-semibold text-slate-600 dark:text-slate-400">{{ $stat['label'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- Team Section --}}
    <div class="mt-16">
        <div class="mb-8 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Editorial Team</span>
            <h2 class="mt-2 font-display text-2xl font-bold text-slate-900 dark:text-white">सम्पादकीय नेतृत्व</h2>
        </div>
        <div class="grid gap-6 md:grid-cols-3">
            @foreach($team as $member)
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-slate-900">
                    <img src="{{ $member['image'] }}" alt="{{ $member['name'] }}" class="h-64 w-full object-cover">
                    <div class="p-5">
                        <h3 class="font-display text-lg font-bold text-slate-900 dark:text-white">{{ $member['name'] }}</h3>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 font-medium">{{ $member['role'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
