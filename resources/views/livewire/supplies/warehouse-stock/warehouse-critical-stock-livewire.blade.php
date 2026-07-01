<div>
    <div class="space-y-5">

        {{-- Stats --}}
        <!-- <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Critical Stocks
                        </p>
                        <p class="mt-2 text-2xl font-bold text-red-600">
                            {{ $criticalCount }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600 dark:bg-red-950/40 dark:text-red-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Out of Stock
                        </p>
                        <p class="mt-2 text-2xl font-bold text-orange-600">
                            {{ $outOfStockCount }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600 dark:bg-orange-950/40 dark:text-orange-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9 8-4.5M12 12 4 7.5m8 4.5v9M4 7.5v9L12 21" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Affected Items
                        </p>
                        <p class="mt-2 text-2xl font-bold text-blue-600">
                            {{ $affectedItems }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.25 6.75h12M8.25 12h12M8.25 17.25h12M3.75 6.75h.008v.008H3.75V6.75Zm0 5.25h.008v.008H3.75V12Zm0 5.25h.008v.008H3.75v-.008Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Warehouses
                        </p>
                        <p class="mt-2 text-2xl font-bold text-emerald-600">
                            {{ $affectedWarehouses }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40 dark:text-emerald-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 21h16.5M4.5 3h15l-.75 18H5.25L4.5 3Zm3.75 4.5h7.5M8.25 11.25h7.5M8.25 15h7.5" />
                        </svg>
                    </div>
                </div>
            </div>

        </div> -->

        {{-- Main Card --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm dark:bg-slate-900">

            {{-- Toolbar --}}
            <div class="border-b border-slate-200 bg-slate-50/60 p-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="space-y-4">

                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">
                            Critical Stock Monitoring
                        </h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Display only stocks where current quantity is less than the reorder level.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-[minmax(260px,420px)_240px_240px] xl:items-center">

                        {{-- Search --}}
                        <div class="relative min-w-0">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                                </svg>
                            </div>

                            <input wire:model.live.debounce.300ms="search"
                                type="text"
                                placeholder="Search item or warehouse..."
                                class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 pl-10 text-sm text-slate-900 focus:border-red-500 focus:ring-red-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-400">
                        </div>

                        {{-- Category --}}
                        <select wire:model.live="categoryFilter"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-red-500 focus:ring-red-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>

                        {{-- Warehouse --}}
                        <select wire:model.live="warehouseFilter"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-red-500 focus:ring-red-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Warehouses</option>
                            @foreach ($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}">
                                {{ $warehouse->name }}
                            </option>
                            @endforeach
                        </select>

                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="relative overflow-x-auto"
                wire:loading.class="opacity-60"
                wire:target="search,categoryFilter,warehouseFilter">

                <table class="w-full text-left text-sm text-slate-500 dark:text-slate-400">
                    <thead class="bg-white text-xs uppercase text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                        <tr class="border-b border-slate-200 dark:border-slate-800">
                            <th class="px-6 py-4">Supply Item</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Warehouse</th>
                            <th class="px-6 py-4 text-center">Current Stock</th>
                            <th class="px-6 py-4 text-center">Reorder Level</th>
                            <th class="px-6 py-4 text-center">Shortage</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($criticalStocks as $stock)
                        @php
                        $item = $stock->supplyItem;
                        $warehouse = $stock->warehouse;

                        $quantity = (int) $stock->quantity;
                        $reorderLevel = (int) ($item?->reorder_level ?? 0);
                        $shortage = max(0, $reorderLevel - $quantity);
                        @endphp

                        <tr wire:key="critical-stock-{{ $stock->id }}"
                            class="border-b border-red-100 bg-red-50/70 hover:bg-red-50 dark:border-red-900/40 dark:bg-red-950/20 dark:hover:bg-red-950/30">

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white text-red-500 ring-1 ring-red-100 dark:bg-slate-900 dark:ring-red-900/50">
                                        @if ($item?->image_path)
                                        <img src="{{ asset('storage/' . $item->image_path) }}"
                                            alt="{{ $item->name }}"
                                            class="h-full w-full object-cover">
                                        @else
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9 8-4.5M12 12 4 7.5m8 4.5v9M4 7.5v9L12 21" />
                                        </svg>
                                        @endif
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-900 dark:text-white">
                                            {{ $item?->name ?? 'Unknown Item' }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            {{ $item?->item_code ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                    {{ $item?->category?->name ?? 'No Category' }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-semibold text-slate-900 dark:text-white">
                                        {{ $warehouse?->name ?? 'No Warehouse' }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        {{ $warehouse?->code ?? '-' }}
                                    </p>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex min-w-20 items-center justify-center rounded-xl bg-red-100 px-3 py-2 text-sm font-bold text-red-700 ring-1 ring-red-200 dark:bg-red-950/40 dark:text-red-300 dark:ring-red-800">
                                    {{ number_format($quantity) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex min-w-20 items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-bold text-slate-700 ring-1 ring-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-700">
                                    {{ number_format($reorderLevel) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex min-w-20 items-center justify-center rounded-xl bg-orange-100 px-3 py-2 text-sm font-bold text-orange-700 ring-1 ring-orange-200 dark:bg-orange-950/40 dark:text-orange-300 dark:ring-orange-800">
                                    {{ number_format($shortage) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if ($quantity <= 0)
                                    <span class="inline-flex rounded-full bg-red-600 px-2.5 py-1 text-xs font-bold text-white">
                                    Out of Stock
                                    </span>
                                    @else
                                    <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                        Critical
                                    </span>
                                    @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40 dark:text-emerald-300">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </div>

                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    No critical stocks found
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    All recorded stocks are above their reorder level.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                {{ $criticalStocks->links() }}
            </div>
        </div>

    </div>
</div>