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
                    Total Issuances
                </p>
                <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                    {{ $totalIssuances }}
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
                <p class="mt-2 text-2xl font-bold text-blue-600">
                    {{ $totalApproved }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Released
                </p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">
                    {{ $totalReleased }}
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
                            Stock Issuance
                        </h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Create, approve, and release stock issuance records.
                        </p>
                    </div>

                    <div class="grid w-full gap-3 sm:grid-cols-2 xl:w-auto xl:grid-cols-3">
                        <div class="relative xl:w-72">
                            <input wire:model.live.debounce.300ms="search"
                                type="text"
                                placeholder="Search issuance..."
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
                            @cannot('issuance.create') disabled @endcannot
                            wire:loading.attr="disabled"
                            type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-300 disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-emerald-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            New Issuance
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
                        Pending Approval
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $activeTab === 'pending' ? 'bg-white/20 text-white' : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $pendingCount }}
                        </span>
                    </button>

                    <button wire:click="setTab('approved')" type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                        {{ $activeTab === 'approved'
                            ? 'bg-blue-600 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-blue-700 dark:bg-slate-800 dark:text-slate-300' }}">
                        Approved
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $activeTab === 'approved' ? 'bg-white/20 text-white' : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $approvedCount }}
                        </span>
                    </button>

                    <button wire:click="setTab('released')" type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                        {{ $activeTab === 'released'
                            ? 'bg-emerald-600 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 dark:bg-slate-800 dark:text-slate-300' }}">
                        Released
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $activeTab === 'released' ? 'bg-white/20 text-white' : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $releasedCount }}
                        </span>
                    </button>

                    <button wire:click="setTab('cancelled')" type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                        {{ $activeTab === 'cancelled'
                            ? 'bg-red-600 text-white'
                            : 'bg-slate-100 text-slate-600 hover:bg-red-50 hover:text-red-700 dark:bg-slate-800 dark:text-slate-300' }}">
                        Cancelled
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $activeTab === 'cancelled' ? 'bg-white/20 text-white' : 'bg-white text-slate-600 dark:bg-slate-700 dark:text-slate-200' }}">
                            {{ $cancelledCount }}
                        </span>
                    </button>

                </div>
            </div>

            {{-- Table --}}
            <div class="relative overflow-x-auto"
                wire:loading.class="opacity-60"
                wire:target="search,warehouseFilter,setTab,submit,approve,release,cancel,delete">

                <table class="w-full text-left text-sm text-slate-500 dark:text-slate-400">
                    <thead class="bg-white text-xs uppercase text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                        <tr class="border-b border-slate-200 dark:border-slate-800">
                            <th class="px-6 py-4">Issuance No.</th>
                            <th class="px-6 py-4">Warehouse</th>
                            <th class="px-6 py-4">Issued To</th>
                            <th class="px-6 py-4">Purpose</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($issuances as $issuance)
                        <tr wire:key="issuance-{{ $issuance->id }}"
                            class="border-b border-slate-100 bg-white hover:bg-emerald-50/60 dark:border-slate-800 dark:bg-slate-900 dark:hover:bg-slate-800">

                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900 dark:text-white">
                                    {{ $issuance->issuance_no }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $issuance->items->count() }} item(s)
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $issuance->warehouse?->name ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $issuance->warehouse?->code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $issuance->issued_to }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $issuance->designation ?: 'No designation' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="max-w-xs truncate text-slate-600 dark:text-slate-300">
                                    {{ $issuance->purpose }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                {{ $issuance->issuance_date ? \Illuminate\Support\Carbon::parse($issuance->issuance_date)->format('M d, Y') : '-' }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($issuance->status === 'released')
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    Released
                                </span>
                                @elseif ($issuance->status === 'approved')
                                <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-bold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                    Approved
                                </span>
                                @elseif ($issuance->status === 'pending')
                                <span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-bold text-orange-700 dark:bg-orange-900/40 dark:text-orange-300">
                                    Pending
                                </span>
                                @elseif ($issuance->status === 'cancelled')
                                <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                    Cancelled
                                </span>
                                @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                    Draft
                                </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">

                                    <button wire:click="viewIssuance({{ $issuance->id }})"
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

                                    @if ($issuance->status === 'draft' && auth()->user()->can('issuance.create'))
                                    <button wire:click="submit({{ $issuance->id }})"
                                        wire:confirm="Submit this issuance for approval?"
                                        type="button"
                                        title="Submit"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-orange-600 hover:bg-orange-100 dark:hover:bg-orange-900/40">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6 12 3.269 3.125A59.77 59.77 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L6 12Zm0 0h7.5" />
                                        </svg>
                                    </button>
                                    @endif

                                    @if ($issuance->status === 'pending' && auth()->user()->can('issuance.approve'))
                                    <button wire:click="approve({{ $issuance->id }})"
                                        wire:confirm="Approve this issuance?"
                                        type="button"
                                        title="Approve"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-blue-600 hover:bg-blue-100 dark:hover:bg-blue-900/40">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                    </button>
                                    @endif

                                    @if ($issuance->status === 'approved' && auth()->user()->can('issuance.release'))
                                    <button wire:click="release({{ $issuance->id }})"
                                        wire:confirm="Release this issuance and deduct warehouse stock?"
                                        type="button"
                                        title="Release"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-emerald-600 hover:bg-emerald-100 dark:hover:bg-emerald-900/40">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8.25 18.75a1.5 1.5 0 0 0 3 0m-3 0a1.5 1.5 0 0 1 3 0m-3 0H6.375a1.125 1.125 0 0 1-1.125-1.125V14.25m6 4.5h4.5m0 0a1.5 1.5 0 0 0 3 0m-3 0a1.5 1.5 0 0 1 3 0m0 0h.375c.621 0 1.125-.504 1.125-1.125V14.25m-15 0h15m-15 0V6.375c0-.621.504-1.125 1.125-1.125h9.75c.621 0 1.125.504 1.125 1.125v7.875" />
                                        </svg>
                                    </button>
                                    @endif

                                    @if (! in_array($issuance->status, ['released', 'cancelled'], true) && auth()->user()->can('issuance.cancel'))
                                    <button wire:click="cancel({{ $issuance->id }})"
                                        wire:confirm="Cancel this issuance?"
                                        type="button"
                                        title="Cancel"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-red-600 hover:bg-red-100 dark:hover:bg-red-900/40">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                    @endif

                                    @if (! in_array($issuance->status, ['approved', 'released'], true) && auth()->user()->can('issuance.delete'))
                                    <button wire:click="delete({{ $issuance->id }})"
                                        wire:confirm="Are you sure you want to delete this issuance?"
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
                                    No stock issuance records found
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Create your first stock issuance record.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                {{ $issuances->links() }}
            </div>
        </div>
    </div>

    {{-- Create Modal --}}
    @if ($showModal)
    <div wire:click.self="closeModal"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4">

        <div class="w-full max-w-5xl rounded-2xl bg-white shadow-2xl dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 p-5 dark:border-slate-800">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        New Stock Issuance
                    </h3>
                    <p class="text-sm text-slate-500">
                        Create draft or submit stock issuance for approval.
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

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Warehouse
                        </label>

                        <select wire:model.defer="warehouse_id"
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
                            No assigned warehouse. You may select warehouse.
                        </p>
                        @endif

                        @error('warehouse_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Issuance Date
                        </label>
                        <input wire:model.defer="issuance_date"
                            type="date"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @error('issuance_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Issued To
                        </label>
                        <input wire:model.defer="issued_to"
                            type="text"
                            placeholder="e.g. PO1 Juan Santos"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @error('issued_to')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Designation
                        </label>
                        <input wire:model.defer="designation"
                            type="text"
                            placeholder="e.g. Patrol Officer"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @error('designation')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Purpose
                        </label>
                        <input wire:model.defer="purpose"
                            type="text"
                            placeholder="e.g. Patrol Operation - Bayambang"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @error('purpose')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Items --}}
                    <div class="sm:col-span-2">
                        <div class="mb-3 flex items-center justify-between">
                            <h4 class="text-sm font-bold text-slate-900 dark:text-white">
                                Issuance Items
                            </h4>

                            <button wire:click="addItemRow"
                                type="button"
                                class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300">
                                Add Item
                            </button>
                        </div>

                        <div class="space-y-3">
                            @foreach ($items as $index => $row)
                            <div wire:key="issuance-item-row-{{ $index }}"
                                class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-950/30 sm:grid-cols-[1fr_160px_40px]">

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
                                    <input wire:model.defer="items.{{ $index }}.quantity_requested"
                                        type="number"
                                        min="1"
                                        placeholder="Requested Qty"
                                        class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                                    @error("items.{$index}.quantity_requested")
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
    @if ($showViewModal && $viewingIssuance)
    <div wire:click.self="closeViewModal"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4">

        <div class="w-full max-w-4xl rounded-2xl bg-white shadow-2xl dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 p-5 dark:border-slate-800">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ $viewingIssuance->issuance_no }}
                    </h3>
                    <p class="text-sm text-slate-500">
                        Stock issuance details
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
                            {{ $viewingIssuance->warehouse?->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Status</p>
                        <p class="font-semibold capitalize text-slate-900 dark:text-white">
                            {{ $viewingIssuance->status }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Issued To</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingIssuance->issued_to }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $viewingIssuance->designation }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Purpose</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingIssuance->purpose }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Issued By</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingIssuance->issuedBy?->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Approved By</p>
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $viewingIssuance->approvedBy?->name ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-800">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800">
                            <tr>
                                <th class="px-4 py-3">Item</th>
                                <th class="px-4 py-3 text-center">Requested</th>
                                <th class="px-4 py-3 text-center">Issued</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($viewingIssuance->items as $item)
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
                                    {{ number_format($item->quantity_requested) }}
                                </td>

                                <td class="px-4 py-3 text-center font-bold text-emerald-600">
                                    {{ number_format($item->quantity_issued) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($viewingIssuance->status === 'released')
                <div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                    This issuance has been released. Warehouse stock was already deducted and recorded in stock transactions.
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>