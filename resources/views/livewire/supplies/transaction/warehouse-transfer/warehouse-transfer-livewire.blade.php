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
                    Total Transfers
                </p>
                <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                    {{ $totalTransfers }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Pending
                </p>
                <p class="mt-2 text-2xl font-bold text-orange-600">
                    {{ $pendingTransfers }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Approved
                </p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">
                    {{ $approvedTransfers }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Rejected
                </p>
                <p class="mt-2 text-2xl font-bold text-red-600">
                    {{ $rejectedTransfers }}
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
                            Warehouse Transfer Requests
                        </h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Request supply transfer to another warehouse and monitor approval status.
                        </p>
                    </div>

                    <div class="grid w-full gap-3 sm:grid-cols-2 xl:w-auto xl:grid-cols-3">
                        <div class="relative xl:w-72">
                            <input wire:model.live.debounce.300ms="search"
                                type="text"
                                placeholder="Search transfer..."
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
                            @cannot('transfer.create') disabled @endcannot
                            wire:loading.attr="disabled"
                            type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-300 disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-emerald-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            New Request
                        </button>
                    </div>
                </div>
            </div>

            {{-- Tabs --}}
            <div class="border-b border-slate-200 bg-white px-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap gap-2 py-3">

                    <button wire:click="setTab('active')"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                        {{ $activeTab === 'active'
                            ? 'bg-emerald-600 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:bg-slate-800 dark:text-slate-300' }}">
                        Active Requests
                        <span class="rounded-full px-2 py-0.5 text-xs
                            {{ $activeTab === 'active'
                                ? 'bg-white/20 text-white'
                                : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $activeCount }}
                        </span>
                    </button>

                    <button wire:click="setTab('your_pending')"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                        {{ $activeTab === 'your_pending'
                            ? 'bg-orange-600 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-orange-50 hover:text-orange-700 dark:bg-slate-800 dark:text-slate-300' }}">
                        Your Pending Requests
                        <span class="rounded-full px-2 py-0.5 text-xs
                            {{ $activeTab === 'your_pending'
                                ? 'bg-white/20 text-white'
                                : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $yourPendingCount }}
                        </span>
                    </button>

                    <button wire:click="setTab('approved')"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                        {{ $activeTab === 'approved'
                            ? 'bg-blue-600 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-blue-700 dark:bg-slate-800 dark:text-slate-300' }}">
                        Approved
                        <span class="rounded-full px-2 py-0.5 text-xs
                            {{ $activeTab === 'approved'
                                ? 'bg-white/20 text-white'
                                : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $approvedCount }}
                        </span>
                    </button>

                    <button wire:click="setTab('rejected')"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                        {{ $activeTab === 'rejected'
                            ? 'bg-red-600 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-red-50 hover:text-red-700 dark:bg-slate-800 dark:text-slate-300' }}">
                        Rejected
                        <span class="rounded-full px-2 py-0.5 text-xs
                            {{ $activeTab === 'rejected'
                                ? 'bg-white/20 text-white'
                                : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $rejectedCount }}
                        </span>
                    </button>

                </div>
            </div>

            {{-- Table --}}
            <div class="relative overflow-x-auto"
                wire:loading.class="opacity-60"
                wire:target="search,warehouseFilter,setTab,approve,reject,cancelOwnRequest,delete">

                <table class="w-full text-left text-sm text-slate-500 dark:text-slate-400">
                    <thead class="bg-white text-xs uppercase text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                        <tr class="border-b border-slate-200 dark:border-slate-800">
                            <th class="px-6 py-4">Transfer No.</th>
                            <th class="px-6 py-4">From</th>
                            <th class="px-6 py-4">To</th>
                            <th class="px-6 py-4">Requested By</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transfers as $transfer)
                        <tr wire:key="transfer-{{ $transfer->id }}"
                            class="border-b border-slate-100 bg-white hover:bg-emerald-50/60 dark:border-slate-800 dark:bg-slate-900 dark:hover:bg-slate-800">

                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900 dark:text-white">
                                    {{ $transfer->transfer_no }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $transfer->items->count() }} item(s)
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $transfer->fromWarehouse?->name ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $transfer->fromWarehouse?->code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $transfer->toWarehouse?->name ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $transfer->toWarehouse?->code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                {{ $transfer->requestedBy?->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $transfer->transfer_date?->format('M d, Y') }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($transfer->status === 'approved')
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    Approved
                                </span>
                                @elseif ($transfer->status === 'rejected')
                                <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                    Rejected
                                </span>
                                @else
                                <span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-bold text-orange-700 dark:bg-orange-900/40 dark:text-orange-300">
                                    Pending
                                </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">

                                    <button wire:click="viewTransfer({{ $transfer->id }})"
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

                                    @if ($activeTab === 'active' && $transfer->status === 'pending' && auth()->user()->can('transfer.approve'))
                                    <button wire:click="approve({{ $transfer->id }})"
                                        wire:confirm="Approve this transfer and update warehouse stocks?"
                                        type="button"
                                        title="Approve"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-emerald-600 hover:bg-emerald-100 dark:hover:bg-emerald-900/40">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                    </button>
                                    @endif

                                    @if ($activeTab === 'active' && $transfer->status === 'pending' && auth()->user()->can('transfer.cancel'))
                                    <button wire:click="reject({{ $transfer->id }})"
                                        wire:confirm="Reject this transfer request?"
                                        type="button"
                                        title="Reject"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-red-600 hover:bg-red-100 dark:hover:bg-red-900/40">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                    @endif

                                    @if ($activeTab === 'your_pending' && $transfer->status === 'pending' && auth()->user()->can('transfer.cancel'))
                                    <button wire:click="cancelOwnRequest({{ $transfer->id }})"
                                        wire:confirm="Cancel your transfer request?"
                                        type="button"
                                        title="Cancel Request"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-red-600 hover:bg-red-100 dark:hover:bg-red-900/40">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                    @endif

                                    @if ($transfer->status !== 'approved' && auth()->user()->can('transfer.delete'))
                                    <button wire:click="delete({{ $transfer->id }})"
                                        wire:confirm="Are you sure you want to delete this transfer?"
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
                                    No warehouse transfer requests found
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Create your first transfer request.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                {{ $transfers->links() }}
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
                        New Warehouse Transfer Request
                    </h3>
                    <p class="text-sm text-slate-500">
                        From warehouse is your assigned warehouse. Select destination warehouse and requested items.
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

                    {{-- From Warehouse --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            From Warehouse
                        </label>

                        <select wire:model.defer="from_warehouse_id"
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
                        @else
                        <p class="mt-1 text-xs text-emerald-600 dark:text-emerald-400">
                            No assigned warehouse. You may select source warehouse.
                        </p>
                        @endif

                        @error('from_warehouse_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- To Warehouse --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            To Warehouse
                        </label>

                        <select wire:model.defer="to_warehouse_id"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                            <option value="">Select destination warehouse</option>

                            @foreach ($warehouses as $warehouse)
                            @if (! $hasWarehouseId || (int) $warehouse->id !== (int) $assignedWarehouseId)
                            <option value="{{ $warehouse->id }}">
                                {{ $warehouse->name }}
                            </option>
                            @endif
                            @endforeach
                        </select>

                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Select the warehouse that will receive and approve this transfer request.
                        </p>

                        @error('to_warehouse_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Date --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Transfer Date
                        </label>
                        <input wire:model.defer="transfer_date"
                            type="date"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @error('transfer_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Requested Items --}}
                    <div class="sm:col-span-2">
                        <div class="mb-3 flex items-center justify-between">
                            <h4 class="text-sm font-bold text-slate-900 dark:text-white">
                                Requested Items
                            </h4>

                            <button wire:click="addItemRow"
                                type="button"
                                class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300">
                                Add Item
                            </button>
                        </div>

                        <div class="space-y-3">
                            @foreach ($items as $index => $row)
                            <div wire:key="item-row-{{ $index }}"
                                class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-950/30 sm:grid-cols-[1fr_140px_40px]">

                                <div>
                                    <select wire:model.defer="items.{{ $index }}.supply_item_id"
                                        class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                        <option value="">Select Supply Item</option>
                                        @foreach ($supplyItems as $supplyItem)
                                        <option value="{{ $supplyItem->id }}">
                                            {{ $supplyItem->item_code }} - {{ $supplyItem->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error("items.{$index}.supply_item_id")
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <input wire:model.defer="items.{{ $index }}.quantity"
                                        type="number"
                                        min="1"
                                        placeholder="Qty"
                                        class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    @error("items.{$index}.quantity")
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button wire:click="removeItemRow({{ $index }})"
                                    type="button"
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600 hover:bg-red-100">
                                    ✕
                                </button>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Remarks --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Remarks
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
                        <span wire:loading.remove wire:target="save">Submit Request</span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- View Modal --}}
    @if ($showViewModal && $viewingTransfer)
    <div wire:click.self="closeViewModal"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4">

        <div class="w-full max-w-3xl rounded-2xl bg-white shadow-2xl dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 p-5 dark:border-slate-800">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ $viewingTransfer->transfer_no }}
                    </h3>
                    <p class="text-sm text-slate-500">
                        Transfer request details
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
                        <p class="text-xs uppercase text-slate-400">From</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingTransfer->fromWarehouse?->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">To</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingTransfer->toWarehouse?->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Requested By</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingTransfer->requestedBy?->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Status</p>
                        <p class="font-semibold capitalize text-slate-900 dark:text-white">
                            {{ $viewingTransfer->status }}
                        </p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-800">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800">
                            <tr>
                                <th class="px-4 py-3">Item</th>
                                <th class="px-4 py-3 text-center">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($viewingTransfer->items as $item)
                            <tr class="border-t border-slate-100 dark:border-slate-800">
                                <td class="px-4 py-3">
                                    {{ $item->supplyItem?->item_code }} - {{ $item->supplyItem?->name }}
                                </td>
                                <td class="px-4 py-3 text-center font-bold">
                                    {{ number_format($item->quantity) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($viewingTransfer->status === 'approved')
                <div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                    This request has been approved. Stocks were already transferred from source warehouse to destination warehouse.
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>