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
                            Total Categories
                        </p>
                        <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $totalCategories ?? $categories->total() }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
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
                            Active
                        </p>
                        <p class="mt-2 text-2xl font-bold text-emerald-600">
                            {{ $activeCategories ?? '—' }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40 dark:text-emerald-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Inactive
                        </p>
                        <p class="mt-2 text-2xl font-bold text-red-600">
                            {{ $inactiveCategories ?? '—' }}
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
                            Ammunition
                        </p>
                        <p class="mt-2 text-2xl font-bold text-blue-600">
                            {{ $ammunitionCategories ?? '—' }}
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
                            Supply Category Directory
                        </h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Search, filter, update status, or manage category records.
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
                                placeholder="Search category..."
                                class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 pl-10 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-400">
                        </div>

                        {{-- Type Filter --}}
                        <select wire:model.live="typeFilter"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Types</option>
                            <option value="ammunition">Ammunition</option>
                            <option value="cleaning_supply">Cleaning Supply</option>
                            <option value="accessory">Accessory</option>
                            <option value="consumable">Consumable</option>
                            <option value="other">Other</option>
                        </select>

                        {{-- Status Filter --}}
                        <select wire:model.live="statusFilter"
                            class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">All Status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>

                        {{-- New Category Button --}}
                        <button wire:click="openCreateModal"
                            @disabled(!auth()->user()->can('supply_category.create'))
                            wire:loading.attr="disabled"
                            type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-300 disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-emerald-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            New Category
                        </button>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="relative overflow-x-auto"
                wire:loading.class="opacity-60"
                wire:target="search,typeFilter,statusFilter,toggleStatus,delete">

                <table class="w-full text-left text-sm text-slate-500 dark:text-slate-400">
                    <thead class="bg-white text-xs uppercase text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                        <tr class="border-b border-slate-200 dark:border-slate-800">
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Slug</th>
                            <th class="px-6 py-4">Type</th>
                            <th class="px-6 py-4">Description</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $category)
                        <tr wire:key="category-{{ $category->id }}"
                            class="border-b border-slate-100 bg-white hover:bg-emerald-50/60 dark:border-slate-800 dark:bg-slate-900 dark:hover:bg-slate-800">

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-sm font-bold uppercase text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                                        {{ strtoupper(substr($category->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-900 dark:text-white">
                                            {{ $category->name }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            Created {{ $category->created_at->format('M d, Y') }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <code class="rounded-lg bg-slate-100 px-2 py-1 text-xs text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                    {{ $category->slug }}
                                </code>
                            </td>

                            <td class="px-6 py-4">
                                @php
                                $typeLabels = [
                                'ammunition' => 'Ammunition',
                                'cleaning_supply' => 'Cleaning Supply',
                                'accessory' => 'Accessory',
                                'consumable' => 'Consumable',
                                'other' => 'Other',
                                ];

                                $typeClasses = [
                                'ammunition' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                                'cleaning_supply' => 'bg-cyan-100 text-cyan-700 dark:bg-cyan-900/40 dark:text-cyan-300',
                                'accessory' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
                                'consumable' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
                                'other' => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
                                ];
                                @endphp

                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $typeClasses[$category->type] ?? $typeClasses['other'] }}">
                                    {{ $typeLabels[$category->type] ?? 'Other' }}
                                </span>
                            </td>

                            <td class="max-w-xs px-6 py-4">
                                <p class="line-clamp-2">
                                    {{ $category->description ?: '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                @if ($category->is_active)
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
                                    <button wire:click="openEditModal({{ $category->id }})"
                                        @disabled(!auth()->user()->can('supply_category.edit'))
                                        wire:loading.attr="disabled"
                                        wire:target="openEditModal({{ $category->id }})"
                                        type="button"
                                        title="Edit Category"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-700 disabled:opacity-60 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </button>

                                    {{-- Toggle Status --}}
                                    <button wire:click="toggleStatus({{ $category->id }})"
                                        @disabled(!auth()->user()->can('supply_category.edit'))
                                        wire:loading.attr="disabled"
                                        wire:target="toggleStatus({{ $category->id }})"
                                        type="button"
                                        title="Toggle Status"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-700 disabled:opacity-60 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.023 9.348h4.992M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M21.015 4.356v4.992m0 0h-4.992m4.992 0-3.181-3.183a8.25 8.25 0 0 0-13.803 3.7" />
                                        </svg>
                                    </button>

                                    {{-- Delete --}}
                                    <button wire:click="delete({{ $category->id }})"
                                        @disabled(!auth()->user()->can('supply_category.delete'))
                                        wire:confirm="Are you sure you want to delete this category?"
                                        wire:loading.attr="disabled"
                                        wire:target="delete({{ $category->id }})"
                                        type="button"
                                        title="Delete Category"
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
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800">
                                    <svg class="h-6 w-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8.25 6.75h12M8.25 12h12M8.25 17.25h12M3.75 6.75h.008v.008H3.75V6.75Zm0 5.25h.008v.008H3.75V12Zm0 5.25h.008v.008H3.75v-.008Z" />
                                    </svg>
                                </div>

                                <p class="font-semibold text-slate-700 dark:text-slate-300">
                                    No supply categories found
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Add your first category or adjust your filters.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                {{ $categories->links() }}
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
                            {{ $editingId ? 'Edit Supply Category' : 'Add Supply Category' }}
                        </h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            {{ $editingId ? 'Update category details.' : 'Create a new inventory supply category.' }}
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
                    <div class="space-y-5 p-5">

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Category Name
                            </label>
                            <input wire:model.live="name"
                                type="text"
                                placeholder="e.g. Pistol Ammo"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Slug
                            </label>
                            <input wire:model.defer="slug"
                                type="text"
                                placeholder="pistol-ammo"
                                class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @error('slug')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                    Type
                                </label>
                                <select wire:model.defer="type"
                                    class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <option value="ammunition">Ammunition</option>
                                    <option value="cleaning_supply">Cleaning Supply</option>
                                    <option value="accessory">Accessory</option>
                                    <option value="consumable">Consumable</option>
                                    <option value="other">Other</option>
                                </select>
                                @error('type')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                    Status
                                </label>
                                <select wire:model.defer="is_active"
                                    class="block w-full rounded-xl border border-slate-300 bg-slate-50 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                @error('is_active')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Description
                            </label>
                            <textarea wire:model.defer="description"
                                rows="3"
                                placeholder="Optional category description"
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
                                {{ $editingId ? 'Update Category' : 'Save Category' }}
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