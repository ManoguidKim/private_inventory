<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InvenTrack — Bullets & Consumable Supplies Inventory</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .hero-grid-bg {
            background-image:
                linear-gradient(rgba(59, 130, 246, 0.12) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59, 130, 246, 0.12) 1px, transparent 1px);
            background-size: 48px 48px;
        }
    </style>
</head>

<body class="bg-white antialiased">

    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur border-b border-blue-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Brand --}}
                <a href="/" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                        </svg>
                    </div>

                    <div class="leading-tight">
                        <p class="text-slate-900 font-semibold text-[15px]">InvenTrack</p>
                        <p class="text-blue-600 text-[10px] uppercase tracking-wider">Inventory System</p>
                    </div>
                </a>

                {{-- Auth --}}
                <div class="flex items-center gap-2">
                    @if (Route::has('login'))
                    @auth
                    <a href="{{ url('/dashboard') }}"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300
                                       font-medium rounded-lg text-sm px-4 py-2 transition-colors">
                        Dashboard
                    </a>
                    @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>


    {{-- ═══════════════════════════════════════
        HERO
    ═════════════════════════════════════════ --}}
    <section class="min-h-screen bg-blue-50 hero-grid-bg flex items-center pt-20 pb-14 px-4 sm:px-6 relative overflow-hidden">

        {{-- Soft blue glows --}}
        <div class="absolute -top-32 -right-20 w-[520px] h-[520px] rounded-full bg-blue-300/40 blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/4 w-[420px] h-[420px] rounded-full bg-sky-200/50 blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto w-full relative z-10">
            <div class="max-w-4xl mx-auto text-center">

                <span class="inline-flex items-center gap-2 bg-white border border-blue-200
                             text-blue-700 text-xs font-semibold uppercase tracking-widest
                             px-4 py-2 rounded-full mb-6 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-blue-500 inline-block"></span>
                    Bullets & Consumable Supplies
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-tight mb-6">
                    Full control over every
                    <span class="text-blue-600">round</span>
                    in stock
                </h1>

                <p class="text-slate-600 text-base sm:text-lg leading-relaxed mb-9 max-w-2xl mx-auto">
                    Real-time tracking of ammunition, cleaning supplies, and consumables —
                    from receiving to issuance, with a complete audit trail on every movement.
                </p>

                <div class="flex flex-wrap gap-3 justify-center">
                    @if (Route::has('login'))
                    @auth
                    <a href="{{ url('/dashboard') }}"
                        class="inline-flex items-center gap-2 text-white bg-blue-600 hover:bg-blue-700
                                       focus:ring-4 focus:ring-blue-300 font-semibold rounded-xl text-sm px-7 py-3 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Go to Dashboard
                    </a>
                    @else
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-2 text-white bg-blue-600 hover:bg-blue-700
                                       focus:ring-4 focus:ring-blue-300 font-semibold rounded-xl text-sm px-7 py-3 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        Sign In
                    </a>
                    @endauth
                    @endif
                </div>

                {{-- Highlight cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-12 max-w-4xl mx-auto">
                    <div class="bg-white border border-blue-100 rounded-2xl p-5 shadow-sm">
                        <div class="w-11 h-11 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                            </svg>
                        </div>

                        <h3 class="text-slate-900 font-semibold text-sm">Stock Receiving</h3>
                        <p class="text-slate-500 text-xs mt-1 leading-relaxed">
                            Log deliveries, quantities, suppliers, and references.
                        </p>
                    </div>

                    <div class="bg-white border border-blue-100 rounded-2xl p-5 shadow-sm">
                        <div class="w-11 h-11 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </div>

                        <h3 class="text-slate-900 font-semibold text-sm">Secure Issuance</h3>
                        <p class="text-slate-500 text-xs mt-1 leading-relaxed">
                            Track released items with approval and accountability.
                        </p>
                    </div>

                    <div class="bg-white border border-blue-100 rounded-2xl p-5 shadow-sm">
                        <div class="w-11 h-11 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>

                        <h3 class="text-slate-900 font-semibold text-sm">Audit Trail</h3>
                        <p class="text-slate-500 text-xs mt-1 leading-relaxed">
                            Record every transaction, movement, and adjustment.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════
        FEATURES
    ═════════════════════════════════════════ --}}
    <section class="bg-white py-20 px-4 sm:px-6" id="features">
        <div class="max-w-7xl mx-auto">

            <div class="text-center mb-12">
                <span class="text-blue-600 text-xs font-semibold uppercase tracking-widest">Core Features</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mt-2">Everything your inventory needs</h2>
                <p class="text-slate-500 text-base mt-3 max-w-lg mx-auto">
                    Designed around the real workflow of managing bullets, cleaning supplies, and consumables in secure environments.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @php
                $features = [
                [
                'bg-blue-50',
                'text-blue-600',
                'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10',
                'Stock Receiving',
                'Log every delivery with supplier, reference number, lot, and per-item cost. Supports purchases, donations, and transfers.'
                ],
                [
                'bg-sky-50',
                'text-sky-600',
                'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
                'Issuance Control',
                'Issue supplies to units or personnel with a draft-to-approval workflow. Track who received what and for what purpose.'
                ],
                [
                'bg-yellow-50',
                'text-yellow-600',
                'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.437L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
                'Low Stock Alerts',
                'Configurable reorder and minimum levels per item. Automatic alerts when supplies fall below threshold.'
                ],
                [
                'bg-indigo-50',
                'text-indigo-600',
                'M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5',
                'Returns Tracking',
                'Record returned supplies with condition tagging — serviceable, unserviceable, or expended — reconciled to the original issuance.'
                ],
                [
                'bg-red-50',
                'text-red-600',
                'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
                'Full Audit Trail',
                'Every stock movement records balance before and after, the operator, timestamp, and links back to the source document.'
                ],
                [
                'bg-cyan-50',
                'text-cyan-600',
                'M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6',
                'Multi-location Stock',
                'Track inventory separately per storage room, cabinet, or warehouse. Transfer between locations with full documentation.'
                ],
                ];
                @endphp

                @foreach ($features as [$iconBg, $iconColor, $iconPath, $title, $desc])
                <div class="bg-white border border-blue-100 rounded-2xl p-6 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <div class="w-11 h-11 {{ $iconBg }} rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 {{ $iconColor }}" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}" />
                        </svg>
                    </div>

                    <h3 class="text-slate-900 font-semibold text-[15px] mb-2">{{ $title }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════
        MODULES
    ═════════════════════════════════════════ --}}
    <section class="bg-blue-50 py-20 px-4 sm:px-6" id="modules">
        <div class="max-w-7xl mx-auto">

            <div class="text-center mb-12">
                <span class="text-blue-600 text-xs font-semibold uppercase tracking-widest">System Modules</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mt-2">All modules, one system</h2>
                <p class="text-slate-500 text-base mt-3 max-w-lg mx-auto">
                    Purpose-built modules for every part of the supply lifecycle — nothing extra, nothing missing.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                @php
                $modules = [
                ['01','Item Catalog','Manage the master list of items: caliber, unit of measure, rounds per box, reorder levels, and images.'],
                ['02','Supplier Directory','Maintain supplier records with contact info, address, and activity status.'],
                ['03','Storage Locations','Define rooms, cabinets, or warehouses. Each item tracks stock per location separately.'],
                ['04','Stock Receipts','Receive items with DR/PO references, cost per unit, lot numbers, and expiry dates.'],
                ['05','Issuance & Approval','Multi-step issuance: draft → pending → approved → released before stock is deducted.'],
                ['06','Returns Module','Accept returned supplies, assess condition, and restock serviceable items automatically.'],
                ['07','Stock Adjustments','Correct discrepancies with manual adjustments tied to a reason and approver.'],
                ['08','Transaction Ledger','Full ledger view — filter by item, location, date range, or transaction type.'],
                ];
                @endphp

                @foreach ($modules as [$num, $title, $desc])
                <div class="flex items-start gap-4 bg-white hover:bg-blue-100 border border-blue-100 hover:border-blue-300
                                rounded-xl px-5 py-4 transition-colors duration-150 group shadow-sm">
                    <span class="text-blue-700 bg-blue-100 group-hover:bg-blue-200 text-xs font-bold
                                     px-2.5 py-1 rounded-lg shrink-0 mt-0.5 transition-colors">
                        {{ $num }}
                    </span>

                    <div>
                        <p class="text-slate-900 font-semibold text-sm">{{ $title }}</p>
                        <p class="text-slate-500 text-xs mt-1 leading-relaxed">{{ $desc }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>

</html>