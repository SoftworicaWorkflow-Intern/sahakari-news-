{{-- Modern Newsroom Admin Dashboard Sidebar Partial --}}
{{-- Mobile Backdrop Overlay --}}
<div id="sidebarBackdrop" class="fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-xs transition-opacity lg:hidden" onclick="closeAdminSidebar()"></div>

{{-- Sidebar Container --}}
<aside id="adminSidebar" 
       class="fixed inset-y-0 left-0 z-50 flex w-[234px] -translate-x-full flex-col justify-between bg-gradient-to-b from-[#0d3b24] via-[#0f2942] to-[#091e12] p-3 text-white shadow-2xl transition-all duration-300 ease-in-out lg:relative lg:inset-auto lg:z-auto lg:translate-x-0 lg:shadow-none shrink-0 overflow-y-auto">
    
    <div>
        {{-- Brand / Header --}}
        <div class="flex items-center justify-between border-b border-white/10 pb-3">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-500/20 ring-1 ring-emerald-400/30 text-amber-300 shadow-sm">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="sidebar-brand-text min-w-0 transition-opacity duration-200">
                    <div class="truncate text-sm font-black tracking-wide text-white font-display">{{ $siteName ?? 'सहकारी खबर' }}</div>
                    <div class="truncate text-[10px] text-emerald-300/80 uppercase font-semibold">Newsroom CMS</div>
                </div>
            </a>

            {{-- Mobile Close Button --}}
            <button type="button" 
                    onclick="closeAdminSidebar()" 
                    aria-label="Close sidebar"
                    class="flex h-8 w-8 items-center justify-center rounded-xl bg-white/10 text-white/80 hover:bg-white/20 hover:text-white lg:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Navigation Links --}}
        <nav class="mt-4 space-y-1">
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}" 
               class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active bg-white/15 text-white shadow-sm ring-1 ring-white/20' : 'text-slate-200 hover:bg-white/5 hover:text-white' }} group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition">
                <span class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-slate-900 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                    </span>
                    <span class="sidebar-label">Dashboard</span>
                </span>
            </a>

            {{-- Articles --}}
            <a href="{{ route('admin.articles') }}" 
               class="sidebar-item {{ request()->routeIs('admin.articles*') ? 'active bg-white/15 text-white shadow-sm ring-1 ring-white/20' : 'text-slate-200 hover:bg-white/5 hover:text-white' }} group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition">
                <span class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-slate-900 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                    </span>
                    <span class="sidebar-label">Articles</span>
                </span>
            </a>

            {{-- Categories --}}
            <a href="{{ route('admin.categories') }}" 
               class="sidebar-item {{ request()->routeIs('admin.categories*') ? 'active bg-white/15 text-white shadow-sm ring-1 ring-white/20' : 'text-slate-200 hover:bg-white/5 hover:text-white' }} group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition">
                <span class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-slate-900 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </span>
                    <span class="sidebar-label">Categories</span>
                </span>
            </a>

            {{-- Gallery --}}
            <a href="{{ route('admin.gallery') }}" 
               class="sidebar-item {{ request()->routeIs('admin.gallery*') ? 'active bg-white/15 text-white shadow-sm ring-1 ring-white/20' : 'text-slate-200 hover:bg-white/5 hover:text-white' }} group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition">
                <span class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-slate-900 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                    </span>
                    <span class="sidebar-label">Media Gallery</span>
                </span>
            </a>

            {{-- Advertisements --}}
            <a href="{{ route('admin.advertisements') }}"
               class="sidebar-item {{ request()->routeIs('admin.advertisements*') ? 'active bg-white/15 text-white shadow-sm ring-1 ring-white/20' : 'text-slate-200 hover:bg-white/5 hover:text-white' }} group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition">
                <span class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-slate-900 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </span>
                    <span class="sidebar-label">Advertisements</span>
                </span>
            </a>

            {{-- Reader Comments --}}
            <a href="{{ route('admin.comments') }}"
               class="sidebar-item {{ request()->routeIs('admin.comments*') ? 'active bg-white/15 text-white shadow-sm ring-1 ring-white/20' : 'text-slate-200 hover:bg-white/5 hover:text-white' }} group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition">
                <span class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-slate-900 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </span>
                    <span class="sidebar-label">Comments</span>
                </span>
            </a>

            {{-- Newsletter Subscribers --}}
            <a href="{{ route('admin.subscribers') }}"
               class="sidebar-item {{ request()->routeIs('admin.subscribers*') ? 'active bg-white/15 text-white shadow-sm ring-1 ring-white/20' : 'text-slate-200 hover:bg-white/5 hover:text-white' }} group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition">
                <span class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-slate-900 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    </span>
                    <span class="sidebar-label">Subscribers</span>
                </span>
            </a>

            {{-- Users --}}
            <a href="{{ route('admin.users') }}" 
               class="sidebar-item {{ request()->routeIs('admin.users*') ? 'active bg-white/15 text-white shadow-sm ring-1 ring-white/20' : 'text-slate-200 hover:bg-white/5 hover:text-white' }} group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition">
                <span class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-slate-900 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </span>
                    <span class="sidebar-label">Users & Staff</span>
                </span>
            </a>

            {{-- Reports --}}
            <a href="{{ route('admin.reports') }}" 
               class="sidebar-item {{ request()->routeIs('admin.reports*') ? 'active bg-white/15 text-white shadow-sm ring-1 ring-white/20' : 'text-slate-200 hover:bg-white/5 hover:text-white' }} group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition">
                <span class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-slate-900 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                    </span>
                    <span class="sidebar-label">Reports & Analytics</span>
                </span>
            </a>

            {{-- Settings & Security Dropdown --}}
            @php($settingsActive = request()->routeIs('admin.settings.*'))
            <div class="pt-1">
                <button type="button"
                        id="settingsDropdownToggle"
                        aria-expanded="{{ $settingsActive ? 'true' : 'false' }}"
                        aria-controls="settingsDropdownMenu"
                        class="sidebar-item {{ $settingsActive ? 'active bg-white/15 text-white shadow-sm ring-1 ring-white/20' : 'text-slate-200 hover:bg-white/5 hover:text-white' }} group flex w-full items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition">
                    <span class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-slate-900 transition">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                        </span>
                        <span class="sidebar-label">Settings &amp; Security</span>
                    </span>
                    <svg id="settingsDropdownChevron"
                         class="sidebar-label h-3.5 w-3.5 shrink-0 text-slate-300 transition-transform duration-200 {{ $settingsActive ? 'rotate-180' : '' }}"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div id="settingsDropdownMenu"
                     class="sidebar-settings-submenu {{ $settingsActive ? '' : 'hidden' }} mt-1 ml-3 space-y-0.5 border-l border-white/15 pl-2.5">
                    <a href="{{ route('admin.settings.general') }}" 
                       class="sidebar-item {{ request()->routeIs('admin.settings.general*') ? 'active bg-white/15 text-white font-bold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center gap-2 rounded-xl px-2.5 py-1.5 text-xs transition">
                        <span>⚙️</span>
                        <span>Website Settings</span>
                    </a>

                    <a href="{{ route('admin.settings.homepage-header') }}" 
                       class="sidebar-item {{ request()->routeIs('admin.settings.homepage-header*') ? 'active bg-white/15 text-white font-bold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center gap-2 rounded-xl px-2.5 py-1.5 text-xs transition">
                        <span>📅</span>
                        <span>Header Date / Ads</span>
                    </a>

                    <a href="{{ route('admin.settings.admins') }}" 
                       class="sidebar-item {{ request()->routeIs('admin.settings.admins*') ? 'active bg-white/15 text-white font-bold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center gap-2 rounded-xl px-2.5 py-1.5 text-xs transition">
                        <span>🛡️</span>
                        <span>Admin Accounts</span>
                    </a>

                    <a href="{{ route('admin.settings.password') }}" 
                       class="sidebar-item {{ request()->routeIs('admin.settings.password*') ? 'active bg-white/15 text-white font-bold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center gap-2 rounded-xl px-2.5 py-1.5 text-xs transition">
                        <span>🔑</span>
                        <span>Change Password</span>
                    </a>
                </div>
            </div>
        </nav>
    </div>

    {{-- Footer Widget: View Public Site & Logout --}}
    <div class="sidebar-footer-widget border-t border-white/10 pt-3 space-y-2">
        <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 rounded-xl bg-white/10 py-2 text-xs font-bold text-white hover:bg-white/20 transition">
            <span>🌐 View Public Site</span>
            <span>↗</span>
        </a>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-600/80 py-2 text-xs font-bold text-white hover:bg-red-600 transition">
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>

<script>
    (function () {
        const toggle = document.getElementById('settingsDropdownToggle');
        const menu = document.getElementById('settingsDropdownMenu');
        const chevron = document.getElementById('settingsDropdownChevron');

        if (!toggle || !menu) {
            return;
        }

        toggle.addEventListener('click', function () {
            const isHidden = menu.classList.toggle('hidden');
            toggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            if (chevron) {
                chevron.classList.toggle('rotate-180', !isHidden);
            }
        });
    })();
</script>
