@extends('layouts.app')

@section('title', 'Admin Login | ' . ($siteName ?? 'सहकारी खबर'))

@section('content')
    <section class="mx-auto max-w-md px-4 py-20 sm:px-6 lg:px-8">
        <div class="rounded-[30px] bg-white p-8 shadow-[0_18px_45px_rgba(19,41,26,0.05)] dark:bg-[#17242b]">
            <div class="mb-8 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-[#2E7D32] to-[#1B5E20] text-2xl text-white shadow-lg shadow-[#2E7D32]/20">🛡️</div>
                <h1 class="mt-5 font-display text-3xl font-bold text-[#1B5E20] dark:text-[#edf5ee]">Admin Login</h1>
                <p class="mt-2 text-sm text-[#4e5b51] dark:text-[#d3e3d5]">Sign in to access the newsroom dashboard.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#1B5E20] dark:text-[#edf5ee]">Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#2E7D32] dark:text-[#edf5ee]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M4 7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9A2.5 2.5 0 0 1 17.5 19h-11A2.5 2.5 0 0 1 4 16.5v-9Z"></path>
                                <path d="m4.5 7 7.5 6 7.5-6"></path>
                            </svg>
                        </span>
                        <input name="email" type="email" value="{{ old('email') }}"
                               class="h-12 w-full rounded-full border border-[#dfeae0] bg-[#f8faf8] pl-11 pr-4 text-sm focus:border-[#2E7D32] focus:outline-none focus:ring-1 focus:ring-[#2E7D32] dark:border-white/10 dark:bg-[#0f1720] dark:text-[#edf5ee]"
                               placeholder="admin@vankokhabar.com" required>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#1B5E20] dark:text-[#edf5ee]">Password</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#2E7D32] dark:text-[#edf5ee]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <rect x="5" y="11" width="14" height="9" rx="2"></rect>
                                <path d="M8 11V8a4 4 0 1 1 8 0v3"></path>
                            </svg>
                        </span>
                        <input name="password" id="adminPasswordInput" type="password" autocomplete="current-password"
                               class="h-12 w-full rounded-full border border-[#dfeae0] bg-[#f8faf8] pl-11 pr-11 text-sm focus:border-[#2E7D32] focus:outline-none focus:ring-1 focus:ring-[#2E7D32] dark:border-white/10 dark:bg-[#0f1720] dark:text-[#edf5ee]"
                               placeholder="••••••••" required>
                        <button type="button"
                                class="password-toggle absolute inset-y-0 right-3 flex items-center text-[#2E7D32] transition hover:text-[#1B5E20] dark:text-[#edf5ee]"
                                aria-label="Show password">
                            <svg class="eye-open h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg class="eye-closed hidden h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M3 3l18 18"></path>
                                <path d="M10.58 10.58A2 2 0 0 0 13.42 13.42"></path>
                                <path d="M9.88 5.08A10.94 10.94 0 0 1 12 5c6.5 0 10 7 10 7a16.2 16.2 0 0 1-3.38 4.72M6.61 6.61A15.8 15.8 0 0 0 2 12s3.5 7 10 7a11.3 11.3 0 0 0 5.39-1.61"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="h-12 w-full rounded-full bg-[#2E7D32] text-sm font-bold text-white shadow-md shadow-[#2E7D32]/20 hover:bg-[#1B5E20] transition-colors">Login to Dashboard</button>
            </form>
        </div>
    </section>

    <script>
        document.querySelectorAll('.password-toggle').forEach((button) => {
            const wrapper = button.closest('.relative');
            const input = wrapper ? wrapper.querySelector('input[type="password"], input[type="text"]') : null;
            const eyeOpen = button.querySelector('.eye-open');
            const eyeClosed = button.querySelector('.eye-closed');

            if (!input || !eyeOpen || !eyeClosed) return;

            button.addEventListener('click', () => {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
                eyeOpen.classList.toggle('hidden', !isPassword);
                eyeClosed.classList.toggle('hidden', isPassword);
            });
        });
    </script>
@endsection
