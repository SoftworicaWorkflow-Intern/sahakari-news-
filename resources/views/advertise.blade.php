@extends('layouts.app')

@section('title', 'हामीसँग विज्ञापन गर्नुहोस् (Advertise With Us) | ' . ($siteName ?? 'सहकारी खबर'))

@section('content')
<div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-8 sm:p-12 shadow-sm dark:border-white/10 dark:bg-slate-900">
        <span class="rounded-full bg-amber-100 px-3.5 py-1 text-xs font-bold text-amber-900 dark:bg-amber-950 dark:text-amber-300">
            सहकार्य र प्रवर्द्धन
        </span>
        <h1 class="mt-4 font-display text-3xl font-black text-slate-900 dark:text-white sm:text-4xl">
            हामीसँग विज्ञापन गर्नुहोस् (Advertise With Us)
        </h1>
        <p class="mt-2 text-sm text-slate-500">
            तपाईंको सहकारी संस्था, वित्तीय सेवा, तालिम वा उत्पादनलाई लक्षित पाठकमाझ पुर्‍याउने उत्कृष्ट माध्यम
        </p>

        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center dark:border-slate-800 dark:bg-slate-800/50">
                <span class="text-3xl">🎯</span>
                <h3 class="mt-3 font-bold text-slate-900 dark:text-white">हेडर ब्यानर (728x90)</h3>
                <p class="mt-1 text-xs text-slate-500">उच्चतम दृश्यता र तत्काल पाठकको ध्यानाकर्षण।</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center dark:border-slate-800 dark:bg-slate-800/50">
                <span class="text-3xl">📰</span>
                <h3 class="mt-3 font-bold text-slate-900 dark:text-white">समाचार भित्र (In-Article)</h3>
                <p class="mt-1 text-xs text-slate-500">प्रत्येक लेखको शीर्ष, मध्य र तल्लो भागमा विज्ञापन स्थान।</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center dark:border-slate-800 dark:bg-slate-800/50">
                <span class="text-3xl">📱</span>
                <h3 class="mt-3 font-bold text-slate-900 dark:text-white">साइडबार ब्यानर (300x250)</h3>
                <p class="mt-1 text-xs text-slate-500">डेस्कटप र मोबाइल दुवैमा स्पष्ट र आकर्षक प्रस्तुति।</p>
            </div>
        </div>

        <div class="mt-10 rounded-2xl bg-emerald-50 p-6 text-center dark:bg-emerald-950/30">
            <h4 class="font-bold text-emerald-900 dark:text-emerald-300">विज्ञापन दररेट तथा थप जानकारीका लागि:</h4>
            <p class="mt-2 text-sm text-slate-700 dark:text-slate-300">
                ईमेल: <strong>{{ $contactEmail ?? 'ads@sahakarikhabar.com' }}</strong> | फोन: <strong>{{ $contactPhone ?? '+९७७-०१-५९०१२३४' }}</strong>
            </p>
        </div>
    </div>
</div>
@endsection
