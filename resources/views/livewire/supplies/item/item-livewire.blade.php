<div>
    <div class="space-y-5">

        {{-- Success Message --}}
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
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Total Items
                        </p>
                        <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $totalItems ?? $items->total() }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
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
                            Ammunition
                        </p>
                        <p class="mt-2 text-2xl font-bold text-blue-600">
                            {{ $ammunitionItems ?? '—' }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v12m6-6H6" />
                        </svg>
                    </div>
                </div>
            </div>
        </div> -->

        {{-- Table Card --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm dark:bg-slate-900">

            {{-- Filters --}}
            <div class="border-b border-slate-200 bg-slate-50/60 p-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">
                            Supply Item Directory
                        </h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Search, filter, update status, or manage item records.
                        </p>
                    </div>

                    <div class="grid w-full gap-3 sm:grid-cols-2 xl:w-auto xl:grid-cols-4">
                        {{-- Search --}}
                        <div class="relative xl:w-72">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                                </svg>
                            </div>

                            <input wire:model.live.debounce.300ms="search"
                                type="text"
                                placeholder="Search item..."
                                class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 pl-10 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-400">
                        </div>

                        {{-- Category Filter --}}
                        <select wire:model.live="categoryFilter"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>

                        {{-- Status Filter --}}
                        <select wire:model.live="statusFilter"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>

                        {{-- Create Item Button --}}
                        {{-- New Item Button --}}
                        <button wire:click="openCreateModal"
                            @disabled(!auth()->user()->can('supply_item.create'))
                            wire:loading.attr="disabled"
                            type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-300 disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-emerald-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            New Item
                        </button>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="relative overflow-x-auto"
                wire:loading.class="opacity-60"
                wire:target="search,categoryFilter,statusFilter,toggleStatus,delete">

                <table class="w-full text-left text-sm text-slate-500 dark:text-slate-400">
                    <thead class="bg-white text-xs uppercase text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                        <tr class="border-b border-slate-200 dark:border-slate-800">
                            <th class="px-6 py-4">Item</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Specs</th>
                            <th class="px-6 py-4">Unit</th>
                            <th class="px-6 py-4">Cost</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($items as $item)
                        <tr wire:key="supply-item-{{ $item->id }}"
                            class="border-b border-slate-100 bg-white hover:bg-emerald-50/60 dark:border-slate-800 dark:bg-slate-900 dark:hover:bg-slate-800">

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-100 dark:bg-slate-800">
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

                            <td class="px-6 py-4">
                                <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                    {{ $item->category?->name ?? 'No category' }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="space-y-0.5 text-xs">
                                    <p>
                                        <span class="text-slate-400">Brand:</span>
                                        {{ $item->brand ?: '-' }}
                                    </p>
                                    <p>
                                        <span class="text-slate-400">Caliber:</span>
                                        {{ $item->caliber ?: '-' }}
                                    </p>
                                    <p>
                                        <span class="text-slate-400">Type:</span>
                                        {{ $item->bullet_type ?: '-' }}
                                    </p>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-700 dark:text-slate-300">
                                    {{ ucfirst($item->unit_of_measure) }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    Reorder: {{ $item->reorder_level }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                @if ($item->unit_cost)
                                <span class="font-medium text-slate-700 dark:text-slate-300">
                                    ₱{{ number_format($item->unit_cost, 2) }}
                                </span>
                                @else
                                -
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                @if ($item->is_active)
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Active
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                    Inactive
                                </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-0">

                                    {{-- Edit --}}
                                    <button wire:click="openEditModal({{ $item->id }})"
                                        @disabled(!auth()->user()->can('supply_item.edit'))
                                        wire:loading.attr="disabled"
                                        wire:target="openEditModal({{ $item->id }})"
                                        type="button"
                                        title="Edit Item"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-700 disabled:opacity-60 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </button>

                                    {{-- Toggle Status --}}
                                    <button wire:click="toggleStatus({{ $item->id }})"
                                        @disabled(!auth()->user()->can('supply_item.edi'))
                                        wire:loading.attr="disabled"
                                        wire:target="toggleStatus({{ $item->id }})"
                                        type="button"
                                        title="Toggle Status"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-700 disabled:opacity-60 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.023 9.348h4.992M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M21.015 4.356v4.992m0 0h-4.992m4.992 0-3.181-3.183a8.25 8.25 0 0 0-13.803 3.7" />
                                        </svg>
                                    </button>

                                    {{-- Delete --}}
                                    <button wire:click="delete({{ $item->id }})"
                                        @disabled(!auth()->user()->can('supply_item.delete'))
                                        wire:confirm="Are you sure you want to delete this item?"
                                        wire:loading.attr="disabled"
                                        wire:target="delete({{ $item->id }})"
                                        type="button"
                                        title="Delete Item"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-700 disabled:opacity-60 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166M19.228 5.79 18.16 19.673A2.25 2.25 0 0 1 15.916 21.75H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a49.488 49.488 0 0 0-7.5 0" />
                                        </svg>
                                    </button>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800">
                                    <svg class="h-6 w-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9 8-4.5M12 12 4 7.5m8 4.5v9M4 7.5v9L12 21" />
                                    </svg>
                                </div>

                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    No supply items found
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Add your first item or adjust your filters.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                {{ $items->links() }}
            </div>
        </div>
    </div>

    {{-- Modal --}}
    @if ($showModal)
    <div wire:click.self="closeModal"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-slate-900/60 p-4">

        <div class="relative w-full max-w-7xl">
            <div class="relative rounded-2xl bg-white shadow-2xl dark:bg-slate-900">

                <div class="flex items-center justify-between rounded-t-2xl border-b border-slate-200 p-5 dark:border-slate-800">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                            {{ $editingId ? 'Edit Supply Item' : 'Add Supply Item' }}
                        </h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            {{ $editingId ? 'Update item details.' : 'Create new supply item record.' }}
                        </p>
                    </div>

                    <button wire:click="closeModal"
                        type="button"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-400 hover:bg-slate-200 hover:text-slate-900 dark:bg-slate-800 dark:hover:bg-slate-700 dark:hover:text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="save">
                    <div class="grid gap-5 p-5 sm:grid-cols-2 lg:grid-cols-3">

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Category
                            </label>
                            <select wire:model="category_id"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Item Code
                            </label>
                            <input wire:model="item_code"
                                type="text"
                                placeholder="AMMO-9MM-FMJ"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @error('item_code')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Item Name
                            </label>
                            <input wire:model="name"
                                type="text"
                                placeholder="9mm FMJ 115gr"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Brand
                            </label>
                            <input wire:model="brand"
                                type="text"
                                placeholder="Brand"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @error('brand')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Caliber
                            </label>
                            <input wire:model="caliber"
                                type="text"
                                placeholder="9mm, .45 ACP"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @error('caliber')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Bullet Type
                            </label>
                            <input wire:model="bullet_type"
                                type="text"
                                placeholder="FMJ, HP, Tracer"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @error('bullet_type')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Grain
                            </label>
                            <input wire:model="grain"
                                type="number"
                                min="0"
                                placeholder="115"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @error('grain')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Unit of Measure
                            </label>
                            <select wire:model="unit_of_measure"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                <option value="round">Round</option>
                                <option value="box">Box</option>
                                <option value="can">Can</option>
                                <option value="bottle">Bottle</option>
                                <option value="piece">Piece</option>
                                <option value="set">Set</option>
                            </select>
                            @error('unit_of_measure')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Rounds Per Unit
                            </label>
                            <input wire:model="rounds_per_unit"
                                type="number"
                                min="0"
                                placeholder="50"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @error('rounds_per_unit')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Reorder Level
                            </label>
                            <input wire:model="reorder_level"
                                type="number"
                                min="0"
                                placeholder="0"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @error('reorder_level')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Unit Cost
                            </label>
                            <input wire:model="unit_cost"
                                type="number"
                                step="0.01"
                                min="0"
                                placeholder="0.00"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @error('unit_cost')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Status
                            </label>
                            <select wire:model="is_active"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            @error('is_active')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2 lg:col-span-3">
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Image
                            </label>

                            <input wire:model="image"
                                type="file"
                                accept="image/*"
                                class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-slate-50 text-sm text-slate-900 file:mr-4 file:border-0 file:bg-emerald-600 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-emerald-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400">

                            @error('image')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            <div class="mt-3">
                                @if ($image)
                                <img src="{{ $image->temporaryUrl() }}"
                                    class="h-24 w-24 rounded-xl object-cover">
                                @elseif ($existingImagePath)
                                <img src="{{ asset('storage/' . $existingImagePath) }}"
                                    class="h-24 w-24 rounded-xl object-cover">
                                @endif
                            </div>
                        </div>

                        <div class="sm:col-span-2 lg:col-span-3">
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Description
                            </label>
                            <textarea wire:model="description"
                                rows="3"
                                placeholder="Optional description"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></textarea>
                            @error('description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="flex items-center justify-end gap-3 rounded-b-2xl border-t border-slate-200 p-5 dark:border-slate-800">
                        <button wire:click="closeModal"
                            type="button"
                            class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
                            Cancel
                        </button>

                        <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="save"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-300 disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-emerald-800">

                            <span wire:loading.remove wire:target="save">
                                {{ $editingId ? 'Update Item' : 'Save Item' }}
                            </span>

                            <span wire:loading wire:target="save">
                                Saving...
                            </span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    @endif
</div>