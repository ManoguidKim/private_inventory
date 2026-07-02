<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Login</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-slate-50">

    <section class="min-h-screen flex flex-col relative overflow-hidden">

        {{-- Decorative background blobs --}}
        <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 bg-emerald-100 rounded-full blur-3xl opacity-60"></div>
        <div class="pointer-events-none absolute top-1/3 -right-32 w-[28rem] h-[28rem] bg-emerald-50 rounded-full blur-3xl opacity-70"></div>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_1px_1px,_theme(colors.slate.200)_1px,_transparent_0)] bg-[size:24px_24px] opacity-40"></div>

        {{-- Top nav bar --}}
        <nav class="w-full px-6 py-4 flex items-center justify-between relative z-10">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-600 flex items-center justify-center shadow-sm shadow-emerald-600/30">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7.5L12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21" />
                    </svg>
                </div>
                <span class="text-slate-900 font-bold text-lg tracking-tight">InvenTrack</span>
            </div>
        </nav>

        {{-- Main content --}}
        <div class="flex-1 flex items-center justify-center px-4 py-8 relative z-10">
            <div class="w-full max-w-5xl grid lg:grid-cols-2 gap-16 items-center">

                {{-- LEFT: Feature list --}}
                <div class="hidden lg:block">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold mb-5">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16h2a1 1 0 110 2H7a1 1 0 110-2h2V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.616a1 1 0 01.894-1.79l1.599.8L9 4.323V3a1 1 0 011-1z" />
                        </svg>
                        Trusted by LGU offices
                    </span>

                    <div class="mb-10">
                        <h2 class="text-3xl font-bold text-slate-900 leading-snug">
                            Manage your inventory<br>with accuracy and control.
                        </h2>
                        <p class="mt-3 text-sm text-slate-500 leading-relaxed max-w-sm">
                            Monitor stocks, track supplies, manage requests, and generate inventory reports securely.
                        </p>
                    </div>

                    <ul class="space-y-6">
                        <li class="flex items-start gap-4 group">
                            <div class="mt-0.5 flex-shrink-0 w-6 h-6 rounded-full bg-emerald-600 flex items-center justify-center shadow shadow-emerald-600/30 group-hover:scale-110 transition-transform">
                                <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-slate-900 font-semibold text-sm">Real-time stock monitoring</p>
                                <p class="text-slate-500 text-sm mt-0.5">Track inventory levels and get alerts before stocks run out.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-4 group">
                            <div class="mt-0.5 flex-shrink-0 w-6 h-6 rounded-full bg-emerald-600 flex items-center justify-center shadow shadow-emerald-600/30 group-hover:scale-110 transition-transform">
                                <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-slate-900 font-semibold text-sm">Secure role-based access</p>
                                <p class="text-slate-500 text-sm mt-0.5">Control who sees and manages your inventory data with confidence.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-4 group">
                            <div class="mt-0.5 flex-shrink-0 w-6 h-6 rounded-full bg-emerald-600 flex items-center justify-center shadow shadow-emerald-600/30 group-hover:scale-110 transition-transform">
                                <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-slate-900 font-semibold text-sm">Detailed inventory reports</p>
                                <p class="text-slate-500 text-sm mt-0.5">Generate accurate supply reports trusted by government offices.</p>
                            </div>
                        </li>
                    </ul>

                    {{-- Bottom footer links --}}
                    <div class="mt-16 flex items-center gap-5">
                        <a href="#" class="text-xs text-slate-400 hover:text-slate-600 transition-colors">About</a>
                        <a href="#" class="text-xs text-slate-400 hover:text-slate-600 transition-colors">Terms &amp; Conditions</a>
                        <a href="#" class="text-xs text-slate-400 hover:text-slate-600 transition-colors">Contact</a>
                    </div>
                </div>

                {{-- RIGHT: Login card --}}
                <div class="w-full">
                    <div class="bg-white/90 backdrop-blur-sm rounded-2xl border border-slate-200 shadow-xl shadow-slate-200/60 p-8 sm:p-10 w-full max-w-md mx-auto lg:mx-0 transition-shadow hover:shadow-2xl hover:shadow-slate-200/70">

                        <div class="mb-7">
                            <div class="lg:hidden w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center shadow-sm shadow-emerald-600/30 mb-4">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20 7.5L12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21" />
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-slate-900">Sign in to your account</h2>
                            <p class="text-sm text-slate-500 mt-1">Welcome back, enter your details below.</p>
                        </div>

                        <x-validation-errors class="mb-5" />

                        @if (session('status'))
                        <div class="mb-5 flex items-start gap-2 p-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            {{ session('status') }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="space-y-5" onsubmit="handleSubmit(this)">
                            @csrf

                            {{-- Email --}}
                            <div>
                                <x-label for="email" value="{{ __('Your email') }}"
                                    class="block mb-1.5 text-sm font-medium text-slate-700" />
                                <div class="relative">
                                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                        </svg>
                                    </div>
                                    <x-input id="email"
                                        type="email"
                                        name="email"
                                        :value="old('email')"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="name@company.com"
                                        class="bg-white border border-slate-300 text-slate-900 text-sm rounded-lg
                                        focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500 block w-full p-2.5 ps-10 transition-shadow" />
                                </div>
                            </div>

                            {{-- Password --}}
                            <div>
                                <x-label for="password" value="{{ __('Password') }}"
                                    class="block mb-1.5 text-sm font-medium text-slate-700" />

                                <div class="relative">
                                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                        </svg>
                                    </div>
                                    <x-input id="password"
                                        type="password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="••••••••"
                                        class="bg-white border border-slate-300 text-slate-900 text-sm rounded-lg
                                        focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500 block w-full p-2.5 ps-10 pe-11 transition-shadow" />

                                    <button type="button"
                                        onclick="togglePassword()"
                                        class="absolute inset-y-0 end-0 flex items-center pe-3 text-slate-400 hover:text-emerald-600 transition-colors"
                                        aria-label="Toggle password visibility">
                                        <svg id="eye-show" class="w-5 h-5" fill="none" stroke="currentColor"
                                            stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <svg id="eye-hide" class="w-5 h-5 hidden" fill="none" stroke="currentColor"
                                            stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Remember + Forgot --}}
                            <div class="flex items-center justify-between">
                                <label for="remember_me" class="flex items-center gap-2 cursor-pointer select-none">
                                    <x-checkbox id="remember_me"
                                        name="remember"
                                        class="w-4 h-4 text-emerald-600 bg-slate-100 border-slate-300 rounded focus:ring-emerald-500" />
                                    <span class="text-sm text-slate-600">{{ __('Remember me') }}</span>
                                </label>

                                @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">
                                    Forgot password?
                                </a>
                                @endif
                            </div>

                            {{-- Submit --}}
                            <button type="submit" id="submit-btn"
                                class="w-full flex items-center justify-center gap-2 text-white bg-emerald-600 hover:bg-emerald-700
                                focus:ring-4 focus:outline-none focus:ring-emerald-300
                                font-semibold rounded-lg text-sm px-5 py-2.5 transition-all shadow-sm shadow-emerald-600/20 hover:shadow-md hover:shadow-emerald-600/30 active:scale-[0.98]">
                                <svg id="submit-spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                                <span id="submit-label">{{ __('Sign in to your account') }}</span>
                            </button>

                            {{-- Register link --}}
                            @if (Route::has('register'))
                            <p class="text-sm text-slate-500 text-center">
                                Don't have an account?
                                <a href="{{ route('register') }}" class="font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">
                                    Create an account
                                </a>
                            </p>
                            @endif
                        </form>

                    </div>
                </div>

            </div>
        </div>

    </section>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const show = document.getElementById('eye-show');
            const hide = document.getElementById('eye-hide');

            if (password.type === 'password') {
                password.type = 'text';
                show.classList.add('hidden');
                hide.classList.remove('hidden');
            } else {
                password.type = 'password';
                show.classList.remove('hidden');
                hide.classList.add('hidden');
            }
        }

        function handleSubmit(form) {
            const btn = document.getElementById('submit-btn');
            const spinner = document.getElementById('submit-spinner');
            const label = document.getElementById('submit-label');
            btn.disabled = true;
            spinner.classList.remove('hidden');
            label.textContent = 'Signing in...';
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>

</html>