@props(['menuId', 'label'])

<div class="relative inline-block text-left">
    <button
        type="button"
        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 transition hover:border-slate-300 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
        data-admin-action-trigger
        data-target="{{ $menuId }}"
        aria-controls="{{ $menuId }}"
        aria-expanded="false"
        aria-label="Open actions for {{ $label }}"
    >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <circle cx="12" cy="5" r="1.6"/>
            <circle cx="12" cy="12" r="1.6"/>
            <circle cx="12" cy="19" r="1.6"/>
        </svg>
    </button>
    <div id="{{ $menuId }}" class="admin-action-menu fixed z-[9999] hidden w-44 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
        {{ $slot }}
    </div>
</div>
