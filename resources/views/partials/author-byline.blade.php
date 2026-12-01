@php
    $bylineName = trim((string) ($authorName ?? ''));
    $bylinePhoto = $authorPhotoUrl ?? null;
    $isCompact = ($size ?? 'normal') === 'compact';
@endphp

<div class="flex min-w-0 items-center gap-2">
    <img
        src="{{ $bylinePhoto ?: asset('image/default-author.svg') }}"
        alt=""
        class="{{ $isCompact ? 'h-8 w-8' : 'h-10 w-10' }} shrink-0 rounded-full border border-emerald-200 bg-emerald-50 object-cover shadow-sm ring-2 ring-white dark:border-emerald-800 dark:bg-slate-800 dark:ring-slate-900"
        loading="lazy"
    >
    <span class="min-w-0 font-semibold text-slate-700 dark:text-slate-200">{{ $bylineName !== '' ? $bylineName : 'सम्पादकीय समूह' }}</span>
</div>
