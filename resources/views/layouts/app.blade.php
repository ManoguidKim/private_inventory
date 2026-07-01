<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <script>
        if (
            localStorage.getItem('color-theme') === 'dark' ||
            (!localStorage.getItem('color-theme') &&
                window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    {{-- Scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Styles --}}
    @livewireStyles
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">

    {{-- TOP NAVBAR --}}
    <nav class="fixed top-0 z-50 w-full border-b border-emerald-700 bg-emerald-600/95 backdrop-blur-xl shadow-sm dark:border-slate-800 dark:bg-slate-900/90">
        <div class="px-4 py-3 lg:px-6">
            <div class="flex items-center justify-between">

                {{-- Left side --}}
                <div class="flex items-center gap-3">

                    {{-- Mobile sidebar button --}}
                    <button data-drawer-target="logo-sidebar"
                        data-drawer-toggle="logo-sidebar"
                        aria-controls="logo-sidebar"
                        type="button"
                        class="inline-flex items-center justify-center rounded-xl p-2 text-emerald-50 hover:bg-white/15 hover:text-white focus:outline-none focus:ring-2 focus:ring-white/40 sm:hidden dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white dark:focus:ring-slate-700">
                        <span class="sr-only">Open sidebar</span>
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    {{-- Brand --}}
                    <a href="/" class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white shadow-lg shadow-emerald-900/20">
                            <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 21h16.5M4.5 3h15l-.75 18H5.25L4.5 3Zm3.75 4.5h7.5M8.25 11.25h7.5M8.25 15h4.5" />
                            </svg>
                        </div>

                        <div class="leading-tight">
                            <p class="text-base font-bold tracking-tight text-white">
                                Inventrack
                            </p>
                            <p class="text-[11px] font-semibold uppercase tracking-widest text-emerald-100">
                                Inventory Management System
                            </p>
                        </div>
                    </a>
                </div>

                {{-- Right side --}}
                <div class="flex items-center gap-2">

                    {{-- Dark mode toggle --}}
                    <button id="theme-toggle"
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-white hover:bg-white/20 hover:text-white focus:outline-none focus:ring-2 focus:ring-white/40 dark:bg-slate-800 dark:text-slate-400 dark:hover:bg-slate-700 dark:hover:text-white dark:focus:ring-slate-700">
                        <span class="sr-only">Toggle dark mode</span>

                        {{-- Moon icon --}}
                        <svg id="theme-toggle-dark-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                        </svg>

                        {{-- Sun icon --}}
                        <svg id="theme-toggle-light-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    {{-- User dropdown --}}
                    <button type="button"
                        class="flex items-center gap-2 rounded-xl bg-white/10 px-2 py-1.5 text-sm hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/40 dark:bg-slate-800 dark:hover:bg-slate-700 dark:focus:ring-slate-700"
                        aria-expanded="false"
                        data-dropdown-toggle="dropdown-user"
                        data-dropdown-placement="bottom-end">

                        <span class="sr-only">Open user menu</span>

                        <img class="h-8 w-8 rounded-lg object-cover ring-2 ring-white/30 dark:ring-slate-700"
                            src="{{ Auth::user()->profile_photo_url }}"
                            alt="user photo">

                        <div class="hidden text-left leading-tight sm:block">
                            <p class="max-w-[130px] truncate text-xs font-semibold text-white">
                                {{ Auth::user()->name ?? 'User' }}
                            </p>
                            <p class="text-[11px] text-emerald-100 dark:text-slate-400">
                                {{ Auth::user()->getRoleNames()->first() }}
                            </p>
                        </div>

                        <svg class="hidden h-4 w-4 text-emerald-100 sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- Dropdown menu --}}
                    <div class="z-50 hidden w-64 divide-y divide-slate-100 rounded-2xl bg-white shadow-xl dark:divide-slate-700 dark:bg-slate-800"
                        id="dropdown-user">

                        <div class="px-4 py-4">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">
                                Welcome, {{ Auth::user()->name ?? 'User' }}
                            </p>

                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                Role: {{ Auth::user()->getRoleNames()->first() }}
                            </p>

                            <p class="mt-1 truncate text-xs font-medium text-slate-700 dark:text-slate-300">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <ul class="py-2">
                            <li>
                                <a href="#"
                                    class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16.5 10.5V6.75a4.5 4.5 0 00-9 0v3.75m-.75 11.25h10.5A2.25 2.25 0 0019.5 19.5v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75A2.25 2.25 0 006.75 21.75z" />
                                    </svg>
                                    Change Password
                                </a>
                            </li>

                            <li>
                                @auth
                                <form action="{{ route('logout') }}" method="post">
                                    @csrf
                                    <button type="submit"
                                        class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                        </svg>
                                        Log out
                                    </button>
                                </form>
                                @endauth
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </nav>


    {{-- SIDEBAR --}}
    <aside id="logo-sidebar"
        class="fixed left-0 top-0 z-40 h-screen w-64 -translate-x-full bg-white pt-20 transition-transform sm:translate-x-0 dark:bg-slate-900"
        aria-label="Sidebar">

        <div class="flex h-full flex-col overflow-y-auto px-3 pb-4">

            <ul class="space-y-1.5 font-medium">

                {{-- MAIN --}}
                <li class="px-2 pt-1 text-[11px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                    Main
                </li>

                <li>
                    <a href="#"
                        class="group flex items-center rounded-xl bg-emerald-50 px-3 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-900/50">
                        <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-300" fill="currentColor" viewBox="0 0 22 21">
                            <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                            <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                        </svg>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>

                @canAny(['warehouse.view', 'supply_item.view', 'supply_category.view', 'supplier.view'])
                {{-- INVENTORY --}}
                <li class="px-2 pt-5 text-[11px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                    Inventory
                </li>

                <li>
                    <button type="button"
                        class="group flex w-full items-center rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-emerald-300"
                        aria-controls="inventory-dropdown"
                        data-collapse-toggle="inventory-dropdown">

                        <svg class="h-5 w-5 text-slate-500 transition group-hover:text-emerald-600 dark:text-slate-400 dark:group-hover:text-emerald-400"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7.5L12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21" />
                        </svg>

                        <span class="ms-3 flex-1 text-left">Inventory Records</span>

                        <svg class="h-3 w-3 text-slate-400" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 4 4 4-4" />
                        </svg>
                    </button>

                    <ul id="inventory-dropdown" class="hidden space-y-1 py-2">
                        @can('supply_item.view')
                        <li>
                            <a href="{{ route('supply-items.index') }}"
                                class="flex items-center rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                Items
                            </a>
                        </li>
                        @endcan

                        @can('supply_category.view')
                        <li>
                            <a href="{{ route('supply-categories.index') }}"
                                class="flex items-center rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                Categories
                            </a>
                        </li>
                        @endcan

                        @can('warehouse.view')
                        <li>
                            <a href="{{ route('warehouse.index') }}"
                                class="flex items-center rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                Storage Locations
                            </a>
                        </li>
                        @endcan

                        @can('supplier.view')
                        <li>
                            <a href="{{ route('suppliers.index') }}"
                                class="flex items-center rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                Suppliers
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endcanAny

                {{-- TRANSACTIONS --}}

                {{-- STOCK MOVEMENT --}}
                <li class="px-2 pt-5 text-[11px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                    Stock Movement
                </li>

                <li>
                    <button type="button"
                        class="group flex w-full items-center rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-emerald-300"
                        aria-controls="stock-dropdown"
                        data-collapse-toggle="stock-dropdown">

                        <svg class="h-5 w-5 text-slate-500 transition group-hover:text-emerald-600 dark:text-slate-400 dark:group-hover:text-emerald-400"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5M16.5 3 21 7.5m0 0L16.5 12M21 7.5H7.5" />
                        </svg>

                        <span class="ms-3 flex-1 text-left">Transactions</span>

                        <svg class="h-3 w-3 text-slate-400" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 4 4 4-4" />
                        </svg>
                    </button>

                    <ul id="stock-dropdown" class="hidden space-y-1 py-2">
                        <li>
                            <a href="#"
                                class="flex items-center justify-between rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                <span>Stock Receiving</span>
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">
                                    ongoing
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('transaction.issuance.index') }}"
                                class="flex items-center justify-between rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                <span>Issuance</span>
                                <!-- <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">
                                    ongoing
                                </span> -->
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('transaction.return.index') }}"
                                class="flex items-center justify-between rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                <span>Returns</span>
                                <!-- <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">
                                    ongoing
                                </span> -->
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('warehouse.supply.item.transfer') }}"
                                class="flex items-center rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                Warehouse Transfer
                            </a>
                        </li>

                    </ul>
                </li>

                {{-- MONITORING --}}
                <li class="px-2 pt-5 text-[11px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                    Monitoring
                </li>

                <li>
                    <a href="{{ route('warehouse.stock') }}"
                        class="group flex items-center rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                        <svg class="h-5 w-5 text-slate-500 transition group-hover:text-emerald-600 dark:text-slate-400 dark:group-hover:text-emerald-400"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125Z" />
                        </svg>
                        <span class="ms-3">Stock Levels</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('warehouse.critical-stock') }}"
                        class="group flex items-center rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                        <svg class="h-5 w-5 text-slate-500 transition group-hover:text-emerald-600 dark:text-slate-400 dark:group-hover:text-emerald-400"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                        <span class="ms-3">Low Stock Alerts</span>
                    </a>
                </li>

                {{-- REPORTS --}}
                <li class="px-2 pt-5 text-[11px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                    Reports
                </li>

                <li>
                    <button type="button"
                        class="group flex w-full items-center rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-emerald-300"
                        aria-controls="report-dropdown"
                        data-collapse-toggle="report-dropdown">

                        <svg class="h-5 w-5 text-slate-500 transition group-hover:text-emerald-600 dark:text-slate-400 dark:group-hover:text-emerald-400"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5A3.375 3.375 0 0010.125 2.25H6.75A2.25 2.25 0 004.5 4.5v15A2.25 2.25 0 006.75 21.75h10.5A2.25 2.25 0 0019.5 19.5v-5.25Z" />
                        </svg>

                        <span class="ms-3 flex-1 text-left">Reports</span>

                        <svg class="h-3 w-3 text-slate-400" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 4 4 4-4" />
                        </svg>
                    </button>

                    <ul id="report-dropdown" class="hidden space-y-1 py-2">
                        <li>
                            <a href="#"
                                class="flex items-center rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                Inventory Summary
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="flex items-center rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                Stock Card
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="flex items-center rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                Issuance Report
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="flex items-center rounded-xl py-2 pl-11 pr-3 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                                Audit Trail
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- ADMINISTRATION --}}
                <li class="px-2 pt-5 text-[11px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                    Administration
                </li>

                <a href="{{ route('role.index') }}"
                    class="group flex items-center rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-emerald-300">

                    <svg class="h-5 w-5 transition text-slate-500 group-hover:text-emerald-600 dark:text-slate-400 dark:group-hover:text-emerald-400"
                        fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 5.25a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 21a7.5 7.5 0 0 1 15 0M19.5 8.25v3m1.5-1.5h-3" />
                    </svg>

                    <span class="ms-3">Roles</span>
                </a>

                <li>
                    <a href="{{ route('user.index') }}"
                        class="group flex items-center rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                        <svg class="h-5 w-5 text-slate-500 transition group-hover:text-emerald-600 dark:text-slate-400 dark:group-hover:text-emerald-400"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21C6.255 21 4.03 20.332 2.146 19.164a6.375 6.375 0 0111.964-3.107M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0Zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0Z" />
                        </svg>
                        <span class="ms-3">Users</span>
                    </a>
                </li>

                <li>
                    <a href="#"
                        class="group flex items-center rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-emerald-300">
                        <svg class="h-5 w-5 text-slate-500 transition group-hover:text-emerald-600 dark:text-slate-400 dark:group-hover:text-emerald-400"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.658.844.1.046.199.095.296.148.326.177.72.177 1.045-.001l1.12-.612a1.125 1.125 0 011.37.258l1.833 1.833c.389.389.5.984.258 1.37l-.612 1.12c-.178.325-.178.719-.001 1.045.053.097.102.196.148.296.158.345.47.595.844.658l1.281.213c.542.09.94.56.94 1.11v2.593c0 .55-.398 1.02-.94 1.11l-1.281.213a1.125 1.125 0 00-.844.658 6.39 6.39 0 01-.148.296c-.177.326-.177.72.001 1.045l.612 1.12a1.125 1.125 0 01-.258 1.37l-1.833 1.833a1.125 1.125 0 01-1.37.258l-1.12-.612a1.125 1.125 0 00-1.045-.001 6.39 6.39 0 01-.296.148c-.345.158-.595.47-.658.844l-.213 1.281c-.09.542-.56.94-1.11.94h-2.593c-.55 0-1.02-.398-1.11-.94l-.213-1.281a1.125 1.125 0 00-.658-.844 6.39 6.39 0 01-.296-.148 1.125 1.125 0 00-1.045.001l-1.12.612a1.125 1.125 0 01-1.37-.258L3.06 18.87a1.125 1.125 0 01-.258-1.37l.612-1.12c.178-.325.178-.719.001-1.045a6.39 6.39 0 01-.148-.296 1.125 1.125 0 00-.844-.658l-1.281-.213a1.125 1.125 0 01-.94-1.11v-2.593c0-.55.398-1.02.94-1.11l1.281-.213c.374-.063.686-.313.844-.658.046-.1.095-.199.148-.296.177-.326.177-.72-.001-1.045l-.612-1.12a1.125 1.125 0 01.258-1.37L4.893 4.08a1.125 1.125 0 011.37-.258l1.12.612c.325.178.719.178 1.045.001.097-.053.196-.102.296-.148.345-.158.595-.47.658-.844l.213-1.281Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0Z" />
                        </svg>
                        <span class="ms-3">Settings</span>
                    </a>
                </li>
            </ul>

            {{-- Bottom status --}}
            <div class="mt-auto pt-4">
                <div class="rounded-2xl bg-emerald-50 p-3 dark:bg-emerald-950/30">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        <p class="text-xs font-semibold text-emerald-700 dark:text-emerald-300">
                            Inventory Online
                        </p>
                    </div>
                    <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                        Secure inventory access
                    </p>
                </div>
            </div>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="min-h-screen bg-slate-50 pt-16 transition-colors dark:bg-slate-950 sm:ml-64">
        <div class="p-4 sm:p-6">
            {{ $slot }}
        </div>
    </main>


    @livewireScripts

    {{-- Flowbite --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>

    {{-- Dark mode script --}}
    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        function refreshThemeIcon() {
            if (document.documentElement.classList.contains('dark')) {
                themeToggleLightIcon.classList.remove('hidden');
                themeToggleDarkIcon.classList.add('hidden');
            } else {
                themeToggleDarkIcon.classList.remove('hidden');
                themeToggleLightIcon.classList.add('hidden');
            }
        }

        refreshThemeIcon();

        themeToggleBtn.addEventListener('click', function() {
            document.documentElement.classList.toggle('dark');

            if (document.documentElement.classList.contains('dark')) {
                localStorage.setItem('color-theme', 'dark');
            } else {
                localStorage.setItem('color-theme', 'light');
            }

            refreshThemeIcon();
        });
    </script>
</body>

</html>