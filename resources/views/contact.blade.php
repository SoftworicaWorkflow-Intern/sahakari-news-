@extends('layouts.app')

@section('title', 'सम्पर्क (Contact Us) | ' . ($siteName ?? 'सहकारी खबर'))

@section('content')
<section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="mb-10 text-center">
        <span class="rounded-full bg-emerald-100 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
            Contact
        </span>
        <h1 class="mt-3 font-display text-3xl font-black text-[#0d5c3a] dark:text-emerald-400 sm:text-4xl">
            सम्पर्क गर्नुहोस्
        </h1>
        <p class="mt-2 text-sm text-slate-500">
            समाचार, सूचना, सुझाव, विज्ञापन वा अन्य सहकार्यका लागि सिधै सम्पर्क गर्नुहोस्
        </p>
    </div>

    <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr]">
        <div class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-slate-900">
                <span class="text-xs font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-400">कार्यालय ठेगाना (Address)</span>
                <p class="mt-2 text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $contactAddress ?? 'काठमाडौं, नेपाल' }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-slate-900">
                <span class="text-xs font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-400">सम्पर्क फोन (Phone)</span>
                <p class="mt-2 text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $contactPhone ?? '+९७७-०१-५९०१२३४' }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-slate-900">
                <span class="text-xs font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-400">ईमेल (Email)</span>
                <p class="mt-2 text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $contactEmail ?? 'contact@sahakarikhabar.com' }}</p>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm dark:border-white/10 dark:bg-slate-900">
            <form onsubmit="event.preventDefault(); alert('तपाईंको सन्देश प्राप्त भयो। छिट्टै सम्पर्क गर्नेछौँ।'); this.reset();" class="space-y-4">
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">तपाईंको पूरा नाम *</label>
                    <input type="text" required class="h-11 w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm outline-none focus:border-emerald-600 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">ईमेल ठेगाना *</label>
                    <input type="email" required class="h-11 w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm outline-none focus:border-emerald-600 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">सन्देश वा जिज्ञासा *</label>
                    <textarea rows="4" required class="w-full rounded-xl border border-slate-300 bg-slate-50 p-4 text-sm outline-none focus:border-emerald-600 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></textarea>
                </div>
                <button type="submit" class="rounded-xl bg-[#0d5c3a] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#166534] transition">
                    सन्देश पठाउनुहोस्
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
