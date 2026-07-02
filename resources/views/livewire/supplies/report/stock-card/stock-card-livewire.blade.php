<div>
    <div class="space-y-5">

        {{-- Stats --}}
        <!-- <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Transactions
                </p>
                <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($totalTransactions) }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Stock In
                </p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">
                    +{{ number_format($stockIn) }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Stock Out
                </p>
                <p class="mt-2 text-2xl font-bold text-red-600">
                    -{{ number_format($stockOut) }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Latest Balance
                </p>
                <p class="mt-2 text-2xl font-bold text-blue-600">
                    {{ number_format($latestBalance) }}
                </p>
            </div>
        </div> -->

        {{-- Main Card --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm dark:bg-slate-900">

            {{-- Toolbar --}}
            <div class="border-b border-slate-200 bg-slate-50/60 p-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="space-y-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">
                            Stock Card / Inventory Ledger
                        </h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            View all stock movements from receipts, issuances, returns, transfers, adjustments, and write-offs.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-[minmax(260px,360px)_220px_260px_200px_160px_160px_120px] xl:items-center">

                        {{-- Search --}}
                        <div>
                            <input wire:model.live.debounce.300ms="search"
                                type="text"
                                placeholder="Search item, warehouse, user..."
                                class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>

                        {{-- Warehouse --}}
                        <select wire:model.live="warehouseFilter"
                            @disabled($hasWarehouseId && ! auth()->user()->can('stock_card.view_any'))
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 disabled:cursor-not-allowed disabled:opacity-70 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Warehouses</option>
                            @foreach ($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}">
                                {{ $warehouse->name }}
                            </option>
                            @endforeach
                        </select>

                        {{-- Supply Item --}}
                        <select wire:model.live="supplyItemFilter"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Supply Items</option>
                            @foreach ($supplyItems as $supplyItem)
                            <option value="{{ $supplyItem->id }}">
                                {{ $supplyItem->item_code }} - {{ $supplyItem->name }}
                            </option>
                            @endforeach
                        </select>

                        {{-- Transaction Type --}}
                        <select wire:model.live="transactionTypeFilter"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Types</option>
                            <option value="receipt">Receipt</option>
                            <option value="issuance">Issuance</option>
                            <option value="return">Return</option>
                            <option value="transfer_in">Transfer In</option>
                            <option value="transfer_out">Transfer Out</option>
                            <option value="adjustment">Adjustment</option>
                            <option value="write_off">Write Off</option>
                        </select>

                        {{-- Date From --}}
                        <input wire:model.live="dateFrom"
                            type="date"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                        {{-- Date To --}}
                        <input wire:model.live="dateTo"
                            type="date"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                        {{-- Clear --}}
                        <button wire:click="clearFilters"
                            type="button"
                            class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
                            Clear
                        </button>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="relative overflow-x-auto"
                wire:loading.class="opacity-60"
                wire:target="search,warehouseFilter,supplyItemFilter,transactionTypeFilter,dateFrom,dateTo,clearFilters">

                <table class="w-full text-left text-sm text-slate-500 dark:text-slate-400">
                    <thead class="bg-white text-xs uppercase text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                        <tr class="border-b border-slate-200 dark:border-slate-800">
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Warehouse</th>
                            <th class="px-6 py-4">Supply Item</th>
                            <th class="px-6 py-4 text-center">Type</th>
                            <th class="px-6 py-4 text-center">Qty</th>
                            <th class="px-6 py-4 text-center">Before</th>
                            <th class="px-6 py-4 text-center">After</th>
                            <th class="px-6 py-4">Performed By</th>
                            <th class="px-6 py-4">Reference</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transactions as $transaction)
                        <tr wire:key="stock-transaction-{{ $transaction->id }}"
                            class="border-b border-slate-100 bg-white hover:bg-emerald-50/60 dark:border-slate-800 dark:bg-slate-900 dark:hover:bg-slate-800">

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900 dark:text-white">
                                    {{ $transaction->transacted_at ? \Carbon\Carbon::parse($transaction->transacted_at)->format('M d, Y') : '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $transaction->transacted_at ? \Carbon\Carbon::parse($transaction->transacted_at)->format('h:i A') : '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $transaction->warehouse?->name ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $transaction->warehouse?->code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $transaction->supplyItem?->name ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $transaction->supplyItem?->item_code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-center">
                                @php
                                $typeLabel = ucwords(str_replace('_', ' ', $transaction->transaction_type));
                                @endphp

                                @if ($transaction->quantity > 0)
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    {{ $typeLabel }}
                                </span>
                                @elseif ($transaction->quantity < 0)
                                    <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                    {{ $typeLabel }}
                                    </span>
                                    @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                        {{ $typeLabel }}
                                    </span>
                                    @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if ($transaction->quantity > 0)
                                <span class="font-bold text-emerald-600">
                                    +{{ number_format($transaction->quantity) }}
                                </span>
                                @elseif ($transaction->quantity < 0)
                                    <span class="font-bold text-red-600">
                                    {{ number_format($transaction->quantity) }}
                                    </span>
                                    @else
                                    <span class="font-bold text-slate-500">
                                        0
                                    </span>
                                    @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                    {{ number_format($transaction->balance_before) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="rounded-lg bg-blue-100 px-2 py-1 text-xs font-bold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                    {{ number_format($transaction->balance_after) }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                {{ $transaction->performedBy?->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                <div>
                                    <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                        {{ class_basename($transaction->reference_type) ?: '-' }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        Ref ID: {{ $transaction->reference_id ?? '-' }}
                                    </p>

                                    @if ($transaction->remarks)
                                    <p class="mt-1 max-w-xs truncate text-xs text-slate-500">
                                        {{ $transaction->remarks }}
                                    </p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    No stock card transactions found
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Stock movements will appear here once transactions are recorded.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>