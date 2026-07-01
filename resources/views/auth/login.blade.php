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

    <section class="min-h-screen flex flex-col">

        {{-- Top nav bar --}}
        <nav class="w-full px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-600 flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7.5L12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21" />
                    </svg>
                </div>
                <span class="text-slate-900 font-bold text-lg tracking-tight">InvenTrack</span>
            </div>
        </nav>

        {{-- Main content --}}
        <div class="flex-1 flex items-center justify-center px-4 py-8">
            <div class="w-full max-w-5xl grid lg:grid-cols-2 gap-16 items-center">

                {{-- LEFT: Feature list --}}
                <div class="hidden lg:block">
                    <div class="mb-10">
                        <h2 class="text-3xl font-bold text-slate-900 leading-snug">
                            Manage your inventory<br>with accuracy and control.
                        </h2>
                        <p class="mt-3 text-sm text-slate-500 leading-relaxed max-w-sm">
                            Monitor stocks, track supplies, manage requests, and generate inventory reports securely.
                        </p>
                    </div>

                    <ul class="space-y-6">
                        <li class="flex items-start gap-4">
                            <div class="mt-0.5 flex-shrink-0 w-6 h-6 rounded-full bg-emerald-600 flex items-center justify-center shadow">
                                <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-slate-900 font-semibold text-sm">Real-time stock monitoring</p>
                                <p class="text-slate-500 text-sm mt-0.5">Track inventory levels and get alerts before stocks run out.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-4">
                            <div class="mt-0.5 flex-shrink-0 w-6 h-6 rounded-full bg-emerald-600 flex items-center justify-center shadow">
                                <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-slate-900 font-semibold text-sm">Secure role-based access</p>
                                <p class="text-slate-500 text-sm mt-0.5">Control who sees and manages your inventory data with confidence.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-4">
                            <div class="mt-0.5 flex-shrink-0 w-6 h-6 rounded-full bg-emerald-600 flex items-center justify-center shadow">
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
                        <a href="#" class="text-xs text-slate-400 hover:text-slate-600">About</a>
                        <a href="#" class="text-xs text-slate-400 hover:text-slate-600">Terms &amp; Conditions</a>
                        <a href="#" class="text-xs text-slate-400 hover:text-slate-600">Contact</a>
                    </div>
                </div>

                {{-- RIGHT: Login card --}}
                <div class="w-full">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-lg p-8 sm:p-10 w-full max-w-md mx-auto lg:mx-0">

                        <div class="mb-7">
                            <h2 class="text-2xl font-bold text-slate-900">Sign in to your account</h2>
                        </div>

                        <x-validation-errors class="mb-5" />

                        @if (session('status'))
                        <div class="mb-5 p-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200">
                            {{ session('status') }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="space-y-5">
                            @csrf

                            {{-- Email --}}
                            <div>
                                <x-label for="email" value="{{ __('Your email') }}"
                                    class="block mb-1.5 text-sm font-medium text-slate-700" />
                                <x-input id="email"
                                    type="email"
                                    name="email"
                                    :value="old('email')"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="name@company.com"
                                    class="bg-white border border-slate-300 text-slate-900 text-sm rounded-lg
                                    focus:ring-emerald-500 focus:border-emerald-500 block w-full p-2.5" />
                            </div>

                            {{-- Password --}}
                            <div>
                                <x-label for="password" value="{{ __('Password') }}"
                                    class="block mb-1.5 text-sm font-medium text-slate-700" />

                                <div class="relative">
                                    <x-input id="password"
                                        type="password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="••••••••"
                                        class="bg-white border border-slate-300 text-slate-900 text-sm rounded-lg
                                        focus:ring-emerald-500 focus:border-emerald-500 block w-full p-2.5 pe-11" />

                                    <button type="button"
                                        onclick="togglePassword()"
                                        class="absolute inset-y-0 end-0 flex items-center pe-3 text-slate-400 hover:text-emerald-600"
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
                                <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                                    <x-checkbox id="remember_me"
                                        name="remember"
                                        class="w-4 h-4 text-emerald-600 bg-slate-100 border-slate-300 rounded focus:ring-emerald-500" />
                                    <span class="text-sm text-slate-600">{{ __('Remember me') }}</span>
                                </label>

                                @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-sm font-semibold text-emerald-600 hover:underline">
                                    Forgot password?
                                </a>
                                @endif
                            </div>

                            {{-- Submit --}}
                            <button type="submit"
                                class="w-full text-white bg-emerald-600 hover:bg-emerald-700
                                focus:ring-4 focus:outline-none focus:ring-emerald-300
                                font-semibold rounded-lg text-sm px-5 py-2.5 transition">
                                {{ __('Sign in to your account') }}
                            </button>

                            {{-- Register link --}}
                            @if (Route::has('register'))
                            <p class="text-sm text-slate-500 text-center">
                                Don't have an account?
                                <a href="{{ route('register') }}" class="font-semibold text-emerald-600 hover:underline">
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
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>

</html>