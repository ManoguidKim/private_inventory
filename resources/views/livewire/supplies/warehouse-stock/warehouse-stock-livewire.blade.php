<div>
    <div class="space-y-5">

        {{-- Flash Message --}}
        @if (session()->has('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-700 shadow-sm dark:border-emerald-900/50 dark:bg-emerald-950/40 dark:text-emerald-300">
            <div class="flex items-center gap-2">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                {{ session('success') }}
            </div>
        </div>
        @endif

        {{-- Stats --}}
        <!-- <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Warehouses
                </p>
                <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                    {{ $totalWarehouses }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Supply Items
                </p>
                <p class="mt-2 text-2xl font-bold text-blue-600">
                    {{ $totalItems }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Total Stock
                </p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">
                    {{ number_format($totalStockQuantity) }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Low Stock Visible
                </p>
                <p class="mt-2 text-2xl font-bold text-red-600">
                    {{ $lowStockVisible }}
                </p>
            </div>
        </div> -->

        {{-- Accordion Card --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm dark:bg-slate-900">

            {{-- Toolbar --}}
            <div class="border-b border-slate-200 bg-slate-50/60 p-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="space-y-4">

                    {{-- Title --}}
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">
                            Warehouse Stock Accordion
                        </h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Click a warehouse to view supply items and current stock. Red rows mean quantity reached reorder level.
                        </p>
                    </div>

                    {{-- Controls --}}
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-[minmax(260px,380px)_220px_220px_160px] xl:items-center">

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
                                placeholder="Search supply item..."
                                class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 pl-10 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-400">
                        </div>

                        {{-- Category --}}
                        <select wire:model.live="categoryFilter"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>

                        {{-- Warehouse --}}
                        <select wire:model.live="warehouseFilter"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Warehouses</option>
                            @foreach ($allWarehouses as $warehouse)
                            <option value="{{ $warehouse->id }}">
                                {{ $warehouse->name }}
                            </option>
                            @endforeach
                        </select>

                        {{-- Save --}}
                        <!-- <button wire:click="saveVisible"
                            wire:loading.attr="disabled"
                            type="button"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-300 disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-emerald-800">
                            <span wire:loading.remove wire:target="saveVisible">
                                Save Visible
                            </span>

                            <span wire:loading wire:target="saveVisible">
                                Saving...
                            </span>
                        </button> -->
                    </div>
                </div>
            </div>

            {{-- Accordion --}}
            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($warehouses as $warehouse)
                @php
                $warehouseTotal = 0;
                $warehouseLowCount = 0;

                foreach ($items as $item) {
                $stockKey = $warehouse->id . '-' . $item->id;
                $quantity = (int) ($stocks[$stockKey]->quantity ?? 0);

                $warehouseTotal += $quantity;

                if ($item->reorder_level > 0 && $quantity <= $item->reorder_level) {
                    $warehouseLowCount++;
                    }
                    }
                    @endphp

                    <details class="group">
                        <summary class="flex cursor-pointer items-center justify-between gap-4 bg-white px-5 py-4 hover:bg-slate-50 dark:bg-slate-900 dark:hover:bg-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-sm font-bold uppercase text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                                    {{ strtoupper(substr($warehouse->name, 0, 1)) }}
                                </div>

                                <div>
                                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                                        {{ $warehouse->name }}
                                    </h3>
                                    <p class="text-xs text-slate-500">
                                        {{ $warehouse->code }} • {{ ucfirst($warehouse->type) }} • {{ $warehouse->location ?: 'No location' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    Stock: {{ number_format($warehouseTotal) }}
                                </span>

                                @if ($warehouseLowCount > 0)
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                    {{ $warehouseLowCount }} Low
                                </span>
                                @endif

                                <svg class="h-5 w-5 text-slate-400 transition group-open:rotate-180"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </div>
                        </summary>

                        <div class="border-t border-slate-200 bg-slate-50/40 p-4 dark:border-slate-800 dark:bg-slate-950/30">
                            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                                <table class="w-full text-left text-sm text-slate-500 dark:text-slate-400">
                                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                        <tr>
                                            <th class="px-5 py-3">Supply Item</th>
                                            <th class="px-5 py-3">Category</th>
                                            <th class="px-5 py-3">Reorder Level</th>
                                            <th class="px-5 py-3 text-center">Current Stock</th>
                                            <th class="px-5 py-3 text-center">Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($items as $item)
                                        @php
                                        $stockKey = $warehouse->id . '-' . $item->id;
                                        $quantity = (int) ($stocks[$stockKey]->quantity ?? 0);
                                        $isLowStock = $item->reorder_level > 0 && $quantity <= $item->reorder_level;
                                            @endphp

                                            <tr class="border-b border-slate-100 last:border-0 dark:border-slate-800
                                                {{ $isLowStock ? 'bg-red-50/80 dark:bg-red-950/20' : 'bg-white dark:bg-slate-900' }}">

                                                <td class="px-5 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-100 dark:bg-slate-800">
                                                            @if ($item->image_path)
                                                            <img src="{{ asset('storage/' . $item->image_path) }}"
                                                                alt="{{ $item->name }}"
                                                                class="h-full w-full object-cover">
                                                            @else
                                                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9 8-4.5M12 12 4 7.5m8 4.5v9M4 7.5v9L12 21" />
                                                            </svg>
                                                            @endif
                                                        </div>

                                                        <div>
                                                            <p class="font-semibold text-slate-900 dark:text-white">
                                                                {{ $item->name }}
                                                            </p>
                                                            <p class="text-xs text-slate-500">
                                                                {{ $item->item_code }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="px-5 py-4">
                                                    <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                                        {{ $item->category?->name ?? 'No Category' }}
                                                    </span>
                                                </td>

                                                <td class="px-5 py-4">
                                                    <span class="font-semibold {{ $isLowStock ? 'text-red-700 dark:text-red-300' : 'text-slate-700 dark:text-slate-300' }}">
                                                        {{ number_format($item->reorder_level) }}
                                                    </span>
                                                </td>

                                                <td class="px-5 py-4 text-center">
                                                    <span class="inline-flex min-w-20 items-center justify-center rounded-xl px-3 py-2 text-sm font-bold {{ $isLowStock ? 'bg-red-100 text-red-700 ring-1 ring-red-200 dark:bg-red-950/30 dark:text-red-300 dark:ring-red-800' : 'bg-slate-100 text-slate-700 ring-1 ring-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-700' }}">
                                                        {{ number_format($quantity) }}
                                                    </span>

                                                    @if ($isLowStock)
                                                    <p class="mt-1 text-[11px] font-semibold text-red-600 dark:text-red-400">
                                                        Reorder needed
                                                    </p>
                                                    @endif
                                                </td>

                                                <td class="px-5 py-4 text-center">
                                                    @if ($isLowStock)
                                                    <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                                        Low Stock
                                                    </span>
                                                    @else
                                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                                        Good
                                                    </span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="px-5 py-10 text-center">
                                                    <p class="font-semibold text-slate-700 dark:text-slate-300">
                                                        No supply items found
                                                    </p>
                                                    <p class="mt-1 text-sm text-slate-500">
                                                        Add supply items first or adjust your filters.
                                                    </p>
                                                </td>
                                            </tr>
                                            @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </details>
                    @empty
                    <div class="px-6 py-12 text-center">
                        <p class="font-semibold text-slate-700 dark:text-slate-300">
                            No warehouses found
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            Add warehouses first or adjust your filters.
                        </p>
                    </div>
                    @endforelse
            </div>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</div>