<div>
    <div class="space-y-5">

        {{-- Flash Messages --}}
        @if (session()->has('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-700 shadow-sm dark:border-emerald-900/50 dark:bg-emerald-950/40 dark:text-emerald-300">
            {{ session('success') }}
        </div>
        @endif

        @if (session()->has('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700 shadow-sm dark:border-red-900/50 dark:bg-red-950/40 dark:text-red-300">
            {{ session('error') }}
        </div>
        @endif

        {{-- Stats --}}
        <!-- <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Total Returns
                </p>
                <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                    {{ $totalReturns }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Returned Qty
                </p>
                <p class="mt-2 text-2xl font-bold text-blue-600">
                    {{ number_format($totalReturnedQty) }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Serviceable Qty
                </p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">
                    {{ number_format($serviceableQty) }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Unserviceable Qty
                </p>
                <p class="mt-2 text-2xl font-bold text-red-600">
                    {{ number_format($nonServiceableQty) }}
                </p>
            </div>
        </div> -->

        {{-- Main Card --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm dark:bg-slate-900">

            {{-- Toolbar --}}
            <div class="border-b border-slate-200 bg-slate-50/60 p-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">
                            Stock Returns
                        </h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Record unused stock returned from released issuances. Serviceable items are added back to stock.
                        </p>
                    </div>

                    <div class="grid w-full gap-3 sm:grid-cols-2 xl:w-auto xl:grid-cols-3">
                        <div class="relative xl:w-72">
                            <input wire:model.live.debounce.300ms="search"
                                type="text"
                                placeholder="Search return..."
                                class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>

                        <select wire:model.live="warehouseFilter"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Warehouses</option>
                            @foreach ($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}">
                                {{ $warehouse->name }}
                            </option>
                            @endforeach
                        </select>

                        <button wire:click="openCreateModal"
                            @cannot('stock_return.create') disabled @endcannot
                            wire:loading.attr="disabled"
                            type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-300 disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-emerald-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            New Return
                        </button>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="relative overflow-x-auto"
                wire:loading.class="opacity-60"
                wire:target="search,warehouseFilter,delete">

                <table class="w-full text-left text-sm text-slate-500 dark:text-slate-400">
                    <thead class="bg-white text-xs uppercase text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                        <tr class="border-b border-slate-200 dark:border-slate-800">
                            <th class="px-6 py-4">Return No.</th>
                            <th class="px-6 py-4">Original Issuance</th>
                            <th class="px-6 py-4">Warehouse</th>
                            <th class="px-6 py-4">Received By</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4 text-center">Items</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($returns as $return)
                        <tr wire:key="return-{{ $return->id }}"
                            class="border-b border-slate-100 bg-white hover:bg-emerald-50/60 dark:border-slate-800 dark:bg-slate-900 dark:hover:bg-slate-800">

                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900 dark:text-white">
                                    {{ $return->return_no }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ number_format($return->items->sum('quantity_returned')) }} total qty
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $return->stockIssuance?->issuance_no ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $return->stockIssuance?->issued_to ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $return->warehouse?->name ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $return->warehouse?->code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                {{ $return->receivedBy?->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $return->return_date?->format('M d, Y') }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                    {{ $return->items->count() }} item(s)
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">

                                    <button wire:click="viewReturn({{ $return->id }})"
                                        type="button"
                                        title="View"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </button>

                                    @if (auth()->user()->can('stock_return.delete'))
                                    <button wire:click="delete({{ $return->id }})"
                                        wire:confirm="Delete this return record? Serviceable returns cannot be deleted because they already updated stock."
                                        type="button"
                                        title="Delete"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166M19.228 5.79 18.16 19.673A2.25 2.25 0 0 1 15.916 21.75H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a49.488 49.488 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                    @endif

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    No stock returns found
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Record your first returned stock.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                {{ $returns->links() }}
            </div>
        </div>
    </div>

    {{-- Create Modal --}}
    @if ($showModal)
    <div wire:click.self="closeModal"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4">

        <div class="w-full max-w-7xl rounded-2xl bg-white shadow-2xl dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 p-5 dark:border-slate-800">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        New Stock Return
                    </h3>
                    <p class="text-sm text-slate-500">
                        Select a released issuance and enter returned quantities.
                    </p>
                </div>

                <button wire:click="closeModal"
                    type="button"
                    class="rounded-lg bg-slate-100 px-3 py-2 text-slate-500 hover:bg-slate-200 dark:bg-slate-800">
                    ✕
                </button>
            </div>

            <form wire:submit.prevent="save">
                <div class="grid gap-5 p-5 sm:grid-cols-2">

                    {{-- Released Issuance --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Released Issuance
                        </label>

                        <select wire:model.live="stock_issuance_id"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Select released issuance</option>

                            @foreach ($releasedIssuances as $issuance)
                            <option value="{{ $issuance->id }}">
                                {{ $issuance->issuance_no }} - {{ $issuance->issued_to }} - {{ $issuance->warehouse?->name }}
                            </option>
                            @endforeach
                        </select>

                        @error('stock_issuance_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Warehouse --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Warehouse
                        </label>

                        <select wire:model.defer="warehouse_id"
                            disabled
                            class="block w-full cursor-not-allowed rounded-xl border border-slate-300 bg-slate-100 p-2.5 text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400">
                            <option value="">Auto-filled from issuance</option>

                            @foreach ($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}">
                                {{ $warehouse->name }}
                            </option>
                            @endforeach
                        </select>

                        @error('warehouse_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Return Date --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Return Date
                        </label>

                        <input wire:model.defer="return_date"
                            type="date"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                        @error('return_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Return Items --}}
                    <div class="sm:col-span-2">
                        <div class="mb-3">
                            <h4 class="text-sm font-bold text-slate-900 dark:text-white">
                                Return Items
                            </h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Only serviceable items will be added back to warehouse stock.
                            </p>
                        </div>

                        @error('items')
                        <p class="mb-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800">
                                    <tr>
                                        <th class="px-4 py-3">Item</th>
                                        <th class="px-4 py-3 text-center">Issued</th>
                                        <th class="px-4 py-3 text-center">Returned</th>
                                        <th class="px-4 py-3 text-center">Remaining</th>
                                        <th class="px-4 py-3 text-center">Qty Return</th>
                                        <th class="px-4 py-3">Condition</th>
                                        <th class="px-4 py-3">Remarks</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($items as $index => $row)
                                    <tr wire:key="return-item-row-{{ $index }}"
                                        class="border-t border-slate-100 dark:border-slate-800">

                                        <td class="px-4 py-3">
                                            <p class="font-semibold text-slate-900 dark:text-white">
                                                {{ $row['item_name'] ?? '-' }}
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                {{ $row['item_code'] ?? '-' }}
                                            </p>

                                            <input type="hidden" wire:model.defer="items.{{ $index }}.supply_item_id">
                                        </td>

                                        <td class="px-4 py-3 text-center font-bold">
                                            {{ number_format($row['quantity_issued'] ?? 0) }}
                                        </td>

                                        <td class="px-4 py-3 text-center font-bold text-blue-600">
                                            {{ number_format($row['already_returned'] ?? 0) }}
                                        </td>

                                        <td class="px-4 py-3 text-center font-bold text-orange-600">
                                            {{ number_format($row['remaining'] ?? 0) }}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            <input wire:model.defer="items.{{ $index }}.quantity_returned"
                                                type="number"
                                                min="0"
                                                max="{{ $row['remaining'] ?? 0 }}"
                                                class="mx-auto block w-24 rounded-xl border border-slate-300 bg-white p-2 text-center text-sm font-semibold focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                                            @error("items.{$index}.quantity_returned")
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                            @enderror
                                        </td>

                                        <td class="px-4 py-3">
                                            <select wire:model.defer="items.{{ $index }}.condition"
                                                class="block w-full rounded-xl border border-slate-300 bg-white p-2 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                                <option value="serviceable">Serviceable</option>
                                                <option value="unserviceable">Unserviceable</option>
                                            </select>

                                            @error("items.{$index}.condition")
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                            @enderror
                                        </td>

                                        <td class="px-4 py-3">
                                            <input wire:model.defer="items.{{ $index }}.remarks"
                                                type="text"
                                                placeholder="Optional remarks"
                                                class="block w-full min-w-44 rounded-xl border border-slate-300 bg-white p-2 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                                            @error("items.{$index}.remarks")
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                            @enderror
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-10 text-center">
                                            <p class="font-semibold text-slate-700 dark:text-slate-300">
                                                Select a released issuance first
                                            </p>
                                            <p class="mt-1 text-sm text-slate-500">
                                                Issued items will appear here.
                                            </p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Remarks --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            General Remarks
                        </label>

                        <textarea wire:model.defer="remarks"
                            rows="3"
                            placeholder="Optional remarks"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-200 p-5 dark:border-slate-800">
                    <button wire:click="closeModal"
                        type="button"
                        class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300">
                        Cancel
                    </button>

                    <button type="submit"
                        wire:loading.attr="disabled"
                        wire:target="save"
                        class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 disabled:opacity-70">
                        <span wire:loading.remove wire:target="save">Save Return</span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- View Modal --}}
    @if ($showViewModal && $viewingReturn)
    <div wire:click.self="closeViewModal"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4">

        <div class="w-full max-w-4xl rounded-2xl bg-white shadow-2xl dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 p-5 dark:border-slate-800">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ $viewingReturn->return_no }}
                    </h3>
                    <p class="text-sm text-slate-500">
                        Stock return details
                    </p>
                </div>

                <button wire:click="closeViewModal"
                    type="button"
                    class="rounded-lg bg-slate-100 px-3 py-2 text-slate-500 hover:bg-slate-200 dark:bg-slate-800">
                    ✕
                </button>
            </div>

            <div class="space-y-4 p-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs uppercase text-slate-400">Warehouse</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingReturn->warehouse?->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Original Issuance</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingReturn->stockIssuance?->issuance_no }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Received By</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingReturn->receivedBy?->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Return Date</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingReturn->return_date?->format('M d, Y') }}
                        </p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-800">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800">
                            <tr>
                                <th class="px-4 py-3">Item</th>
                                <th class="px-4 py-3 text-center">Returned Qty</th>
                                <th class="px-4 py-3 text-center">Condition</th>
                                <th class="px-4 py-3 text-center">Stock Effect</th>
                                <th class="px-4 py-3">Remarks</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($viewingReturn->items as $item)
                            <tr class="border-t border-slate-100 dark:border-slate-800">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-900 dark:text-white">
                                        {{ $item->supplyItem?->name }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        {{ $item->supplyItem?->item_code }}
                                    </p>
                                </td>

                                <td class="px-4 py-3 text-center font-bold">
                                    {{ number_format($item->quantity_returned) }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @if ($item->condition === 'serviceable')
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                        Serviceable
                                    </span>
                                    @else
                                    <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                        Unserviceable
                                    </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @if ($item->condition === 'serviceable')
                                    <span class="font-bold text-emerald-600">
                                        +{{ number_format($item->quantity_returned) }}
                                    </span>
                                    @else
                                    <span class="text-slate-500">
                                        No stock add
                                    </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    {{ $item->remarks ?: '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($viewingReturn->remarks)
                <div class="rounded-xl bg-slate-50 p-4 text-sm text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    {{ $viewingReturn->remarks }}
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>