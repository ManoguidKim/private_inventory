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
                    Total Adjustments
                </p>
                <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                    {{ $totalAdjustments }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Pending
                </p>
                <p class="mt-2 text-2xl font-bold text-orange-600">
                    {{ $totalPending }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Approved
                </p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">
                    {{ $totalApproved }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Rejected
                </p>
                <p class="mt-2 text-2xl font-bold text-red-600">
                    {{ $totalRejected }}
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
                            Stock Adjustments
                        </h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Request and approve stock corrections due to miscount, damage, expiry, loss, or system error.
                        </p>
                    </div>

                    <div class="grid w-full gap-3 sm:grid-cols-2 xl:w-auto xl:grid-cols-3">
                        <div class="relative xl:w-72">
                            <input wire:model.live.debounce.300ms="search"
                                type="text"
                                placeholder="Search adjustment..."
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
                            @cannot('stock_adjustment.create') disabled @endcannot
                            wire:loading.attr="disabled"
                            type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-300 disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-emerald-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            New Adjustment
                        </button>
                    </div>
                </div>
            </div>

            {{-- Tabs --}}
            <div class="border-b border-slate-200 bg-white px-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap gap-2 py-3">

                    <button wire:click="setTab('draft')" type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                        {{ $activeTab === 'draft'
                            ? 'bg-slate-700 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300' }}">
                        Draft
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $activeTab === 'draft' ? 'bg-white/20 text-white' : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $draftCount }}
                        </span>
                    </button>

                    <button wire:click="setTab('pending')" type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                        {{ $activeTab === 'pending'
                            ? 'bg-orange-600 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-orange-50 hover:text-orange-700 dark:bg-slate-800 dark:text-slate-300' }}">
                        Pending
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $activeTab === 'pending' ? 'bg-white/20 text-white' : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $pendingCount }}
                        </span>
                    </button>

                    <button wire:click="setTab('approved')" type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                        {{ $activeTab === 'approved'
                            ? 'bg-emerald-600 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:bg-slate-800 dark:text-slate-300' }}">
                        Approved
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $activeTab === 'approved' ? 'bg-white/20 text-white' : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $approvedCount }}
                        </span>
                    </button>

                    <button wire:click="setTab('rejected')" type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                        {{ $activeTab === 'rejected'
                            ? 'bg-red-600 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-red-50 hover:text-red-700 dark:bg-slate-800 dark:text-slate-300' }}">
                        Rejected
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $activeTab === 'rejected' ? 'bg-white/20 text-white' : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $rejectedCount }}
                        </span>
                    </button>

                </div>
            </div>

            {{-- Table --}}
            <div class="relative overflow-x-auto"
                wire:loading.class="opacity-60"
                wire:target="search,warehouseFilter,setTab,submit,approve,reject,delete">

                <table class="w-full text-left text-sm text-slate-500 dark:text-slate-400">
                    <thead class="bg-white text-xs uppercase text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                        <tr class="border-b border-slate-200 dark:border-slate-800">
                            <th class="px-6 py-4">Adjustment No.</th>
                            <th class="px-6 py-4">Warehouse</th>
                            <th class="px-6 py-4">Supply Item</th>
                            <th class="px-6 py-4 text-center">Type</th>
                            <th class="px-6 py-4 text-center">Qty</th>
                            <th class="px-6 py-4 text-center">Before / After</th>
                            <th class="px-6 py-4">Reason</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($adjustments as $adjustment)
                        <tr wire:key="adjustment-{{ $adjustment->id }}"
                            class="border-b border-slate-100 bg-white hover:bg-emerald-50/60 dark:border-slate-800 dark:bg-slate-900 dark:hover:bg-slate-800">

                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900 dark:text-white">
                                    {{ $adjustment->adjustment_no }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    Requested by {{ $adjustment->requestedBy?->name ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $adjustment->warehouse?->name ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $adjustment->warehouse?->code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $adjustment->supplyItem?->name ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $adjustment->supplyItem?->item_code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if ($adjustment->type === 'add')
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    Add
                                </span>
                                @else
                                <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                    Deduct
                                </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center font-bold">
                                {{ number_format($adjustment->quantity) }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <span class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                        {{ number_format($adjustment->quantity_before) }}
                                    </span>
                                    <span class="text-slate-400">→</span>
                                    <span class="rounded-lg bg-blue-100 px-2 py-1 text-xs font-bold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                        {{ number_format($adjustment->quantity_after) }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                {{ ucwords(str_replace('_', ' ', $adjustment->reason)) }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($adjustment->status === 'approved')
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    Approved
                                </span>
                                @elseif ($adjustment->status === 'pending')
                                <span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-bold text-orange-700 dark:bg-orange-900/40 dark:text-orange-300">
                                    Pending
                                </span>
                                @elseif ($adjustment->status === 'rejected')
                                <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                    Rejected
                                </span>
                                @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                    Draft
                                </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">

                                    <button wire:click="viewAdjustment({{ $adjustment->id }})"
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

                                    @if ($adjustment->status === 'draft' && auth()->user()->can('stock_adjustment.create'))
                                    <button wire:click="submit({{ $adjustment->id }})"
                                        wire:confirm="Submit this stock adjustment for approval?"
                                        type="button"
                                        title="Submit"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-orange-600 hover:bg-orange-100 dark:hover:bg-orange-900/40">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6 12 3.269 3.125A59.77 59.77 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L6 12Zm0 0h7.5" />
                                        </svg>
                                    </button>
                                    @endif

                                    @if ($adjustment->status === 'pending' && auth()->user()->can('stock_adjustment.approve'))
                                    <button wire:click="approve({{ $adjustment->id }})"
                                        wire:confirm="Approve this stock adjustment and update warehouse stock?"
                                        type="button"
                                        title="Approve"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-emerald-600 hover:bg-emerald-100 dark:hover:bg-emerald-900/40">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                    </button>
                                    @endif

                                    @if ($adjustment->status === 'pending' && auth()->user()->can('stock_adjustment.reject'))
                                    <button wire:click="reject({{ $adjustment->id }})"
                                        wire:confirm="Reject this stock adjustment?"
                                        type="button"
                                        title="Reject"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-red-600 hover:bg-red-100 dark:hover:bg-red-900/40">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                    @endif

                                    @if ($adjustment->status !== 'approved' && auth()->user()->can('stock_adjustment.delete'))
                                    <button wire:click="delete({{ $adjustment->id }})"
                                        wire:confirm="Are you sure you want to delete this adjustment?"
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
                            <td colspan="9" class="px-6 py-12 text-center">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    No stock adjustments found
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Create your first stock adjustment request.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                {{ $adjustments->links() }}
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
                        New Stock Adjustment
                    </h3>
                    <p class="text-sm text-slate-500">
                        Create adjustment request. Stock will update only after approval.
                    </p>
                </div>

                <button wire:click="closeModal"
                    type="button"
                    class="rounded-lg bg-slate-100 px-3 py-2 text-slate-500 hover:bg-slate-200 dark:bg-slate-800">
                    ✕
                </button>
            </div>

            <form>
                <div class="grid gap-5 p-5 sm:grid-cols-2">

                    {{-- Warehouse --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Warehouse
                        </label>

                        <select wire:model.live="warehouse_id"
                            @disabled($hasWarehouseId)
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white
                                {{ $hasWarehouseId ? 'cursor-not-allowed opacity-70' : '' }}">
                            <option value="">Select Warehouse</option>
                            @foreach ($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}">
                                {{ $warehouse->name }}
                            </option>
                            @endforeach
                        </select>

                        @if ($hasWarehouseId)
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Locked to your assigned warehouse.
                        </p>
                        @endif

                        @error('warehouse_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Supply Item --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Supply Item
                        </label>

                        <select wire:model.live="supply_item_id"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Select Supply Item</option>
                            @foreach ($supplyItems as $supplyItem)
                            <option value="{{ $supplyItem->id }}">
                                {{ $supplyItem->item_code }} - {{ $supplyItem->name }}
                            </option>
                            @endforeach
                        </select>

                        @error('supply_item_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Type --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Adjustment Type
                        </label>

                        <select wire:model.live="type"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="add">Add Stock</option>
                            <option value="deduct">Deduct Stock</option>
                        </select>

                        @error('type')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Quantity --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Quantity
                        </label>

                        <input wire:model.live.debounce.300ms="quantity"
                            type="number"
                            min="1"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                        @error('quantity')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Reason --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Reason
                        </label>

                        <select wire:model.defer="reason"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="miscount">Miscount</option>
                            <option value="damage">Damage</option>
                            <option value="expired">Expired</option>
                            <option value="found">Found / Unrecorded Stock</option>
                            <option value="theft_loss">Theft / Loss</option>
                            <option value="system_error">System Error</option>
                            <option value="other">Other</option>
                        </select>

                        @error('reason')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Preview --}}
                    <div class="sm:col-span-2">
                        <div class="grid gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950/30 sm:grid-cols-3">
                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-500">
                                    Current Stock
                                </p>
                                <p class="mt-1 text-xl font-bold text-slate-900 dark:text-white">
                                    {{ number_format($currentStock) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-500">
                                    Adjustment
                                </p>
                                <p class="mt-1 text-xl font-bold {{ $type === 'add' ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $type === 'add' ? '+' : '-' }}{{ number_format((int) $quantity) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-500">
                                    After Approval
                                </p>
                                <p class="mt-1 text-xl font-bold {{ $previewAfter < 0 ? 'text-red-600' : 'text-blue-600' }}">
                                    {{ number_format($previewAfter) }}
                                </p>
                            </div>
                        </div>

                        @if ($previewAfter < 0)
                            <p class="mt-2 text-xs font-semibold text-red-600">
                            Warning: this adjustment will result in negative stock.
                            </p>
                            @endif
                    </div>

                    {{-- Remarks --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Remarks
                        </label>

                        <textarea wire:model.defer="remarks"
                            rows="3"
                            placeholder="Explain the reason for this adjustment"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></textarea>

                        @error('remarks')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col justify-end gap-3 border-t border-slate-200 p-5 dark:border-slate-800 sm:flex-row">
                    <button wire:click="closeModal"
                        type="button"
                        class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300">
                        Cancel
                    </button>

                    <button wire:click="saveDraft"
                        type="button"
                        wire:loading.attr="disabled"
                        wire:target="saveDraft"
                        class="rounded-xl bg-slate-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 disabled:opacity-70">
                        <span wire:loading.remove wire:target="saveDraft">Save Draft</span>
                        <span wire:loading wire:target="saveDraft">Saving...</span>
                    </button>

                    <button wire:click="saveAndSubmit"
                        type="button"
                        wire:loading.attr="disabled"
                        wire:target="saveAndSubmit"
                        class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 disabled:opacity-70">
                        <span wire:loading.remove wire:target="saveAndSubmit">Submit for Approval</span>
                        <span wire:loading wire:target="saveAndSubmit">Submitting...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- View Modal --}}
    @if ($showViewModal && $viewingAdjustment)
    <div wire:click.self="closeViewModal"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4">

        <div class="w-full max-w-3xl rounded-2xl bg-white shadow-2xl dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 p-5 dark:border-slate-800">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ $viewingAdjustment->adjustment_no }}
                    </h3>
                    <p class="text-sm text-slate-500">
                        Stock adjustment details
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
                            {{ $viewingAdjustment->warehouse?->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Supply Item</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingAdjustment->supplyItem?->name }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $viewingAdjustment->supplyItem?->item_code }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Type</p>
                        <p class="font-semibold capitalize {{ $viewingAdjustment->type === 'add' ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $viewingAdjustment->type }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Quantity</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ number_format($viewingAdjustment->quantity) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Before</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ number_format($viewingAdjustment->quantity_before) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">After</p>
                        <p class="font-semibold text-blue-600">
                            {{ number_format($viewingAdjustment->quantity_after) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Requested By</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingAdjustment->requestedBy?->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Approved By</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingAdjustment->approvedBy?->name ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="rounded-xl bg-slate-50 p-4 text-sm text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    <p class="font-semibold text-slate-900 dark:text-white">
                        Reason: {{ ucwords(str_replace('_', ' ', $viewingAdjustment->reason)) }}
                    </p>

                    @if ($viewingAdjustment->remarks)
                    <p class="mt-2">
                        {{ $viewingAdjustment->remarks }}
                    </p>
                    @endif

                    @if ($viewingAdjustment->rejection_reason)
                    <p class="mt-2 font-semibold text-red-600">
                        Rejection Reason: {{ $viewingAdjustment->rejection_reason }}
                    </p>
                    @endif
                </div>

                @if ($viewingAdjustment->status === 'approved')
                <div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                    This adjustment has been approved. Warehouse stock was already updated and recorded in stock transactions.
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>