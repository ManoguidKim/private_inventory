<x-app-layout>

     @if (! ($canViewAnalytics ?? false))
     {{-- Welcome Message --}}
     <div class="space-y-6">
          <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-600 via-emerald-500 to-teal-500 p-8 shadow-sm">
               <div class="max-w-4xl">
                    <div class="inline-flex rounded-full bg-white/20 px-3 py-1 text-xs font-bold uppercase tracking-wide text-white">
                         Welcome
                    </div>

                    <h1 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">
                         Inventory Management System
                    </h1>

                    <p class="mt-3 text-sm leading-6 text-emerald-50 sm:text-base">
                         This system helps manage supplies, warehouse stocks, receiving, issuance, returns,
                         transfers, stock adjustments, and inventory monitoring in a structured and auditable way.
                    </p>

                    <div class="mt-6 rounded-2xl bg-white/15 p-4 text-sm text-white backdrop-blur">
                         You currently do not have permission to view the analytics dashboard. You can still access
                         modules that are assigned to your role.
                    </div>
               </div>
          </div>

          {{-- Feature Cards --}}
          <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40">
                         <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5 12 3 3.75 7.5 12 12l8.25-4.5ZM3.75 7.5V16.5L12 21l8.25-4.5V7.5" />
                         </svg>
                    </div>
                    <h2 class="mt-4 text-base font-bold text-slate-900 dark:text-white">
                         Warehouse Stock
                    </h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                         Monitor supply quantities per warehouse and identify low or critical stock levels.
                    </p>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-950/40">
                         <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 0 3 0m-3 0a1.5 1.5 0 0 1 3 0m-3 0H6.375A1.125 1.125 0 0 1 5.25 17.625V14.25m6 4.5h4.5m0 0a1.5 1.5 0 0 0 3 0m-3 0a1.5 1.5 0 0 1 3 0m0 0h.375c.621 0 1.125-.504 1.125-1.125V14.25m-15 0h15" />
                         </svg>
                    </div>
                    <h2 class="mt-4 text-base font-bold text-slate-900 dark:text-white">
                         Stock Issuance
                    </h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                         Issue supplies to personnel or units with approval and stock deduction controls.
                    </p>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-50 text-orange-600 dark:bg-orange-950/40">
                         <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5M16.5 3 21 7.5m0 0L16.5 12M21 7.5H7.5" />
                         </svg>
                    </div>
                    <h2 class="mt-4 text-base font-bold text-slate-900 dark:text-white">
                         Transfers and Returns
                    </h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                         Transfer supplies between warehouses and record returned unused items properly.
                    </p>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-600 dark:bg-red-950/40">
                         <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4.5m0 3.75h.008v.008H12v-.008ZM10.29 3.86 1.82 18a2.25 2.25 0 0 0 1.93 3.375h16.5A2.25 2.25 0 0 0 22.18 18L13.71 3.86a2.25 2.25 0 0 0-3.42 0Z" />
                         </svg>
                    </div>
                    <h2 class="mt-4 text-base font-bold text-slate-900 dark:text-white">
                         Audit Trail
                    </h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                         Every stock movement is recorded in the stock card ledger for accountability.
                    </p>
               </div>

          </div>

          {{-- Access Notice --}}
          <div class="rounded-3xl border border-orange-200 bg-orange-50 p-5 dark:border-orange-900/50 dark:bg-orange-950/30">
               <div class="flex gap-3">
                    <div class="mt-0.5 text-orange-600">
                         <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4.5m0 3.75h.008v.008H12v-.008ZM10.29 3.86 1.82 18a2.25 2.25 0 0 0 1.93 3.375h16.5A2.25 2.25 0 0 0 22.18 18L13.71 3.86a2.25 2.25 0 0 0-3.42 0Z" />
                         </svg>
                    </div>

                    <div>
                         <h3 class="text-sm font-bold text-orange-800 dark:text-orange-300">
                              Analytics Access Required
                         </h3>
                         <p class="mt-1 text-sm text-orange-700 dark:text-orange-400">
                              To view charts, reports, and system-wide inventory analytics, please request the
                              <span class="font-bold">analytics.view</span> permission from the system administrator.
                         </p>
                    </div>
               </div>
          </div>
     </div>
     @else
     <div class="space-y-6">

          {{-- Hero Header --}}
          <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-600 via-emerald-500 to-teal-500 p-6 shadow-sm">
               <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                         <div class="inline-flex rounded-full bg-white/20 px-3 py-1 text-xs font-bold uppercase tracking-wide text-white">
                              Supply Inventory Analytics
                         </div>

                         <h1 class="mt-3 text-2xl font-extrabold text-white sm:text-3xl">
                              Inventory Dashboard
                         </h1>

                         <p class="mt-2 max-w-3xl text-sm text-emerald-50">
                              Detailed monitoring of stock quantity, stock value, stock movements, critical items, issuances, returns, transfers, and adjustments.
                         </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                         <div class="rounded-2xl bg-white/15 p-4 text-white backdrop-blur">
                              <p class="text-xs text-emerald-50">Date</p>
                              <p class="mt-1 text-sm font-bold">{{ now()->format('M d, Y') }}</p>
                         </div>

                         <div class="rounded-2xl bg-white/15 p-4 text-white backdrop-blur">
                              <p class="text-xs text-emerald-50">Stock In</p>
                              <p class="mt-1 text-sm font-bold">+{{ number_format($stockInQty) }}</p>
                         </div>

                         <div class="rounded-2xl bg-white/15 p-4 text-white backdrop-blur">
                              <p class="text-xs text-emerald-50">Stock Out</p>
                              <p class="mt-1 text-sm font-bold">-{{ number_format($stockOutQty) }}</p>
                         </div>
                    </div>
               </div>
          </div>

          {{-- Main KPI Cards --}}
          <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <div class="flex items-center justify-between gap-4">
                         <div>
                              <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                   Total Stock Quantity
                              </p>
                              <p class="mt-2 text-2xl font-extrabold text-emerald-600">
                                   {{ number_format($totalStockQuantity) }}
                              </p>
                         </div>
                         <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40">
                              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5 12 3 3.75 7.5 12 12l8.25-4.5ZM3.75 7.5V16.5L12 21l8.25-4.5V7.5" />
                              </svg>
                         </div>
                    </div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <div class="flex items-center justify-between gap-4">
                         <div>
                              <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                   Estimated Stock Value
                              </p>
                              <p class="mt-2 text-2xl font-extrabold text-blue-600">
                                   ₱{{ number_format($totalStockValue, 2) }}
                              </p>
                         </div>
                         <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-950/40">
                              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m3-9.75A3 3 0 0 0 12 6c-1.657 0-3 .84-3 1.875S10.343 9.75 12 9.75s3 .84 3 1.875S13.657 13.5 12 13.5a3 3 0 0 1-3-2.25" />
                              </svg>
                         </div>
                    </div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <div class="flex items-center justify-between gap-4">
                         <div>
                              <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                   Critical Stock Items
                              </p>
                              <p class="mt-2 text-2xl font-extrabold text-red-600">
                                   {{ number_format($criticalStockCount) }}
                              </p>
                         </div>
                         <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-red-50 text-red-600 dark:bg-red-950/40">
                              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4.5m0 3.75h.008v.008H12v-.008ZM10.29 3.86 1.82 18a2.25 2.25 0 0 0 1.93 3.375h16.5A2.25 2.25 0 0 0 22.18 18L13.71 3.86a2.25 2.25 0 0 0-3.42 0Z" />
                              </svg>
                         </div>
                    </div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <div class="flex items-center justify-between gap-4">
                         <div>
                              <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                   Zero Stock Records
                              </p>
                              <p class="mt-2 text-2xl font-extrabold text-orange-600">
                                   {{ number_format($zeroStockCount) }}
                              </p>
                         </div>
                         <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-orange-50 text-orange-600 dark:bg-orange-950/40">
                              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 1 0 5.636 5.636a9 9 0 0 0 12.728 12.728ZM5.636 5.636l12.728 12.728" />
                              </svg>
                         </div>
                    </div>
               </div>

          </div>

          {{-- Secondary KPI Cards --}}
          <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Warehouses</p>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">
                         {{ number_format($activeWarehouses) }}/{{ number_format($totalWarehouses) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Active / total warehouses</p>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Supply Items</p>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">
                         {{ number_format($activeSupplyItems) }}/{{ number_format($totalSupplyItems) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Active / total items</p>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Ledger Transactions</p>
                    <p class="mt-2 text-2xl font-extrabold text-blue-600">
                         {{ number_format($totalTransactions) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Stock card entries</p>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Pending Issuances</p>
                    <p class="mt-2 text-2xl font-extrabold text-orange-600">
                         {{ number_format($pendingIssuancesCount) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Awaiting approval</p>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Pending Adjustments</p>
                    <p class="mt-2 text-2xl font-extrabold text-orange-600">
                         {{ number_format($pendingAdjustmentsCount) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Awaiting approval</p>
               </div>

          </div>

          {{-- Main Charts --}}
          <div class="grid gap-5 xl:grid-cols-3">

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900 xl:col-span-2">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         12-Month Stock Movement
                    </h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                         Stock in, stock out, and net movement per month.
                    </p>
                    <div id="movementChart" class="mt-4"></div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Transaction Type Mix
                    </h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                         Ledger records grouped by transaction type.
                    </p>
                    <div id="transactionTypeChart" class="mt-4"></div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Daily Transaction Trend
                    </h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                         Stock ledger entries over the last 14 days.
                    </p>
                    <div id="dailyTransactionChart" class="mt-4"></div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Stock by Category
                    </h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                         Current stock quantity grouped by supply category.
                    </p>
                    <div id="categoryStockChart" class="mt-4"></div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Return Condition
                    </h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                         Serviceable versus unserviceable returned quantities.
                    </p>
                    <div id="returnConditionChart" class="mt-4"></div>
               </div>

          </div>

          {{-- Warehouse Charts --}}
          <div class="grid gap-5 xl:grid-cols-2">

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Current Stock by Warehouse
                    </h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                         Top warehouses by current quantity.
                    </p>
                    <div id="stockByWarehouseChart" class="mt-4"></div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Stock Value by Warehouse
                    </h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                         Estimated inventory value by warehouse based on unit cost.
                    </p>
                    <div id="stockValueChart" class="mt-4"></div>
               </div>

          </div>

          {{-- Critical and Top Issued --}}
          <div class="grid gap-5 xl:grid-cols-2">

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Critical Stock vs Reorder Level
                    </h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                         Items where current quantity is below reorder level.
                    </p>
                    <div id="criticalStockChart" class="mt-4"></div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Top Issued Items
                    </h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                         Most issued supply items based on stock ledger.
                    </p>
                    <div id="topIssuedChart" class="mt-4"></div>
               </div>

          </div>

          {{-- Status Charts --}}
          <div class="grid gap-5 xl:grid-cols-4">

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Issuance Status
                    </h2>
                    <div id="issuanceStatusChart" class="mt-4"></div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Transfer Status
                    </h2>
                    <div id="transferStatusChart" class="mt-4"></div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Adjustment Status
                    </h2>
                    <div id="adjustmentStatusChart" class="mt-4"></div>
               </div>

               <div class="rounded-3xl bg-white p-5 shadow-sm dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                         Pending Workload
                    </h2>

                    <div class="mt-5 space-y-4">
                         <div>
                              <div class="mb-1 flex justify-between text-xs font-semibold text-slate-500">
                                   <span>Issuances</span>
                                   <span>{{ $pendingIssuancesCount }}</span>
                              </div>
                              <div class="h-2 rounded-full bg-slate-100 dark:bg-slate-800">
                                   <div class="h-2 rounded-full bg-orange-500" style="width: {{ min(100, $pendingIssuancesCount * 10) }}%"></div>
                              </div>
                         </div>

                         <div>
                              <div class="mb-1 flex justify-between text-xs font-semibold text-slate-500">
                                   <span>Transfers</span>
                                   <span>{{ $pendingTransfersCount }}</span>
                              </div>
                              <div class="h-2 rounded-full bg-slate-100 dark:bg-slate-800">
                                   <div class="h-2 rounded-full bg-blue-500" style="width: {{ min(100, $pendingTransfersCount * 10) }}%"></div>
                              </div>
                         </div>

                         <div>
                              <div class="mb-1 flex justify-between text-xs font-semibold text-slate-500">
                                   <span>Adjustments</span>
                                   <span>{{ $pendingAdjustmentsCount }}</span>
                              </div>
                              <div class="h-2 rounded-full bg-slate-100 dark:bg-slate-800">
                                   <div class="h-2 rounded-full bg-red-500" style="width: {{ min(100, $pendingAdjustmentsCount * 10) }}%"></div>
                              </div>
                         </div>
                    </div>
               </div>

          </div>

          {{-- Tables --}}
          <div class="grid gap-5 xl:grid-cols-2">

               {{-- Critical Stock Table --}}
               <div class="overflow-hidden rounded-3xl bg-white shadow-sm dark:bg-slate-900">
                    <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                         <h2 class="text-base font-bold text-slate-900 dark:text-white">
                              Critical Stock List
                         </h2>
                         <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                              Top items with highest shortage.
                         </p>
                    </div>

                    <div class="overflow-x-auto">
                         <table class="w-full text-left text-sm">
                              <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800">
                                   <tr>
                                        <th class="px-5 py-3">Item</th>
                                        <th class="px-5 py-3">Warehouse</th>
                                        <th class="px-5 py-3 text-center">Current</th>
                                        <th class="px-5 py-3 text-center">Reorder</th>
                                        <th class="px-5 py-3 text-center">Shortage</th>
                                   </tr>
                              </thead>

                              <tbody>
                                   @forelse ($criticalRows as $row)
                                   <tr class="border-t border-slate-100 dark:border-slate-800">
                                        <td class="px-5 py-3">
                                             <p class="font-semibold text-slate-900 dark:text-white">
                                                  {{ $row->item_name }}
                                             </p>
                                             <p class="text-xs text-slate-500">
                                                  {{ $row->item_code }}
                                             </p>
                                        </td>

                                        <td class="px-5 py-3 text-slate-600 dark:text-slate-300">
                                             {{ $row->warehouse_name }}
                                        </td>

                                        <td class="px-5 py-3 text-center font-bold text-red-600">
                                             {{ number_format($row->quantity) }}
                                        </td>

                                        <td class="px-5 py-3 text-center">
                                             {{ number_format($row->reorder_level) }}
                                        </td>

                                        <td class="px-5 py-3 text-center">
                                             <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                                  {{ number_format($row->shortage) }}
                                             </span>
                                        </td>
                                   </tr>
                                   @empty
                                   <tr>
                                        <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                             No critical stock found.
                                        </td>
                                   </tr>
                                   @endforelse
                              </tbody>
                         </table>
                    </div>
               </div>

               {{-- Recent Transactions --}}
               <div class="overflow-hidden rounded-3xl bg-white shadow-sm dark:bg-slate-900">
                    <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                         <h2 class="text-base font-bold text-slate-900 dark:text-white">
                              Recent Stock Ledger
                         </h2>
                         <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                              Latest stock card transactions.
                         </p>
                    </div>

                    <div class="overflow-x-auto">
                         <table class="w-full text-left text-sm">
                              <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800">
                                   <tr>
                                        <th class="px-5 py-3">Date</th>
                                        <th class="px-5 py-3">Item</th>
                                        <th class="px-5 py-3">Type</th>
                                        <th class="px-5 py-3 text-center">Qty</th>
                                        <th class="px-5 py-3 text-center">Balance</th>
                                   </tr>
                              </thead>

                              <tbody>
                                   @forelse ($recentTransactions as $row)
                                   <tr class="border-t border-slate-100 dark:border-slate-800">
                                        <td class="px-5 py-3">
                                             <p class="font-semibold text-slate-900 dark:text-white">
                                                  {{ $row->transacted_at ? \Carbon\Carbon::parse($row->transacted_at)->format('M d') : '-' }}
                                             </p>
                                             <p class="text-xs text-slate-500">
                                                  {{ $row->transacted_at ? \Carbon\Carbon::parse($row->transacted_at)->format('h:i A') : '-' }}
                                             </p>
                                        </td>

                                        <td class="px-5 py-3">
                                             <p class="font-semibold text-slate-900 dark:text-white">
                                                  {{ $row->item_name }}
                                             </p>
                                             <p class="text-xs text-slate-500">
                                                  {{ $row->warehouse_name }}
                                             </p>
                                        </td>

                                        <td class="px-5 py-3">
                                             {{ ucwords(str_replace('_', ' ', $row->transaction_type)) }}
                                        </td>

                                        <td class="px-5 py-3 text-center font-bold {{ $row->quantity > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                             {{ $row->quantity > 0 ? '+' : '' }}{{ number_format($row->quantity) }}
                                        </td>

                                        <td class="px-5 py-3 text-center">
                                             <span class="rounded-lg bg-blue-100 px-2 py-1 text-xs font-bold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                                  {{ number_format($row->balance_after) }}
                                             </span>
                                        </td>
                                   </tr>
                                   @empty
                                   <tr>
                                        <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                             No recent transactions.
                                        </td>
                                   </tr>
                                   @endforelse
                              </tbody>
                         </table>
                    </div>
               </div>

          </div>

          {{-- Pending Panels --}}
          <div class="grid gap-5 xl:grid-cols-3">

               {{-- Pending Issuances --}}
               <div class="overflow-hidden rounded-3xl bg-white shadow-sm dark:bg-slate-900">
                    <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                         <div class="flex items-center justify-between">
                              <div>
                                   <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                        Pending Issuances
                                   </h2>
                                   <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        Latest pending issuance records.
                                   </p>
                              </div>

                              <span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-bold text-orange-700 dark:bg-orange-900/40 dark:text-orange-300">
                                   {{ $pendingIssuanceRows->count() }}
                              </span>
                         </div>
                    </div>

                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                         @forelse ($pendingIssuanceRows as $row)
                         <div class="p-5">
                              <p class="font-bold text-slate-900 dark:text-white">
                                   {{ $row->issuance_no }}
                              </p>
                              <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                                   {{ $row->issued_to }}
                              </p>
                              <p class="mt-1 text-xs text-slate-500">
                                   {{ $row->warehouse_name }} • {{ $row->requested_by_name }}
                              </p>
                              <p class="mt-2 text-xs text-slate-400">
                                   {{ $row->created_at ? \Carbon\Carbon::parse($row->created_at)->diffForHumans() : '' }}
                              </p>
                         </div>
                         @empty
                         <div class="p-8 text-center text-sm text-slate-500">
                              No pending issuances.
                         </div>
                         @endforelse
                    </div>
               </div>

               {{-- Pending Transfers --}}
               <div class="overflow-hidden rounded-3xl bg-white shadow-sm dark:bg-slate-900">
                    <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                         <div class="flex items-center justify-between">
                              <div>
                                   <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                        Pending Transfers
                                   </h2>
                                   <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        Latest pending warehouse transfers.
                                   </p>
                              </div>

                              <span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-bold text-orange-700 dark:bg-orange-900/40 dark:text-orange-300">
                                   {{ $pendingTransferRows->count() }}
                              </span>
                         </div>
                    </div>

                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                         @forelse ($pendingTransferRows as $row)
                         <div class="p-5">
                              <p class="font-bold text-slate-900 dark:text-white">
                                   {{ $row->transfer_no }}
                              </p>
                              <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                                   {{ $row->from_warehouse_name }} → {{ $row->to_warehouse_name }}
                              </p>
                              <p class="mt-1 text-xs text-slate-500">
                                   {{ $row->requested_by_name }}
                              </p>
                              <p class="mt-2 text-xs text-slate-400">
                                   {{ $row->created_at ? \Carbon\Carbon::parse($row->created_at)->diffForHumans() : '' }}
                              </p>
                         </div>
                         @empty
                         <div class="p-8 text-center text-sm text-slate-500">
                              No pending transfers.
                         </div>
                         @endforelse
                    </div>
               </div>

               {{-- Pending Adjustments --}}
               <div class="overflow-hidden rounded-3xl bg-white shadow-sm dark:bg-slate-900">
                    <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                         <div class="flex items-center justify-between">
                              <div>
                                   <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                        Pending Adjustments
                                   </h2>
                                   <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        Latest pending stock corrections.
                                   </p>
                              </div>

                              <span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-bold text-orange-700 dark:bg-orange-900/40 dark:text-orange-300">
                                   {{ $pendingAdjustmentRows->count() }}
                              </span>
                         </div>
                    </div>

                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                         @forelse ($pendingAdjustmentRows as $row)
                         <div class="p-5">
                              <p class="font-bold text-slate-900 dark:text-white">
                                   {{ $row->adjustment_no }}
                              </p>
                              <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                                   {{ $row->item_name }} • {{ ucfirst($row->type) }} {{ number_format($row->quantity) }}
                              </p>
                              <p class="mt-1 text-xs text-slate-500">
                                   {{ $row->warehouse_name }} • {{ ucwords(str_replace('_', ' ', $row->reason)) }}
                              </p>
                              <p class="mt-2 text-xs text-slate-400">
                                   {{ $row->created_at ? \Carbon\Carbon::parse($row->created_at)->diffForHumans() : '' }}
                              </p>
                         </div>
                         @empty
                         <div class="p-8 text-center text-sm text-slate-500">
                              No pending adjustments.
                         </div>
                         @endforelse
                    </div>
               </div>

          </div>
     </div>
     @endif

     <!-- <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script> -->

     <script>
          document.addEventListener('DOMContentLoaded', function() {
               const isDark = document.documentElement.classList.contains('dark');
               const textColor = isDark ? '#cbd5e1' : '#334155';
               const gridColor = isDark ? '#334155' : '#e2e8f0';

               const base = {
                    chart: {
                         toolbar: {
                              show: false
                         },
                         fontFamily: 'Inter, ui-sans-serif, system-ui'
                    },
                    dataLabels: {
                         enabled: false
                    },
                    grid: {
                         borderColor: gridColor
                    },
                    legend: {
                         labels: {
                              colors: textColor
                         }
                    },
                    tooltip: {
                         theme: isDark ? 'dark' : 'light'
                    },
                    xaxis: {
                         labels: {
                              style: {
                                   colors: textColor
                              }
                         }
                    },
                    yaxis: {
                         labels: {
                              style: {
                                   colors: textColor
                              }
                         }
                    },
                    noData: {
                         text: 'No data available',
                         align: 'center',
                         verticalAlign: 'middle',
                         style: {
                              color: textColor,
                              fontSize: '14px'
                         }
                    }
               };

               function renderChart(id, options) {
                    const el = document.querySelector(id);
                    if (!el) return;
                    new ApexCharts(el, options).render();
               }

               renderChart('#movementChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'area',
                         height: 360
                    },
                    series: [{
                              name: 'Stock In',
                              data: @json($movementIn)
                         },
                         {
                              name: 'Stock Out',
                              data: @json($movementOut)
                         },
                         {
                              name: 'Net Movement',
                              data: @json($movementNet)
                         },
                    ],
                    xaxis: {
                         ...base.xaxis,
                         categories: @json($movementLabels)
                    },
                    stroke: {
                         curve: 'smooth',
                         width: 3
                    },
                    fill: {
                         type: 'gradient',
                         gradient: {
                              opacityFrom: 0.35,
                              opacityTo: 0.05
                         }
                    }
               });

               renderChart('#dailyTransactionChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'line',
                         height: 310
                    },
                    series: [{
                         name: 'Transactions',
                         data: @json($dailyTransactionData)
                    }],
                    xaxis: {
                         ...base.xaxis,
                         categories: @json($dailyLabels)
                    },
                    stroke: {
                         curve: 'smooth',
                         width: 3
                    }
               });

               renderChart('#transactionTypeChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'donut',
                         height: 330
                    },
                    series: @json($transactionTypeData),
                    labels: @json($transactionTypeLabels)
               });

               renderChart('#categoryStockChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'donut',
                         height: 310
                    },
                    series: @json($categoryStockData),
                    labels: @json($categoryStockLabels)
               });

               renderChart('#returnConditionChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'pie',
                         height: 310
                    },
                    series: @json($returnConditionData),
                    labels: @json($returnConditionLabels)
               });

               renderChart('#stockByWarehouseChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'bar',
                         height: 360
                    },
                    series: [{
                         name: 'Stock Quantity',
                         data: @json($stockByWarehouseData)
                    }],
                    xaxis: {
                         ...base.xaxis,
                         categories: @json($stockByWarehouseLabels)
                    },
                    plotOptions: {
                         bar: {
                              borderRadius: 6,
                              horizontal: true
                         }
                    }
               });

               renderChart('#stockValueChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'bar',
                         height: 360
                    },
                    series: [{
                         name: 'Stock Value',
                         data: @json($stockValueData)
                    }],
                    xaxis: {
                         ...base.xaxis,
                         categories: @json($stockValueLabels)
                    },
                    plotOptions: {
                         bar: {
                              borderRadius: 6,
                              horizontal: true
                         }
                    },
                    tooltip: {
                         theme: isDark ? 'dark' : 'light',
                         y: {
                              formatter: function(value) {
                                   return '₱' + Number(value).toLocaleString();
                              }
                         }
                    }
               });

               renderChart('#criticalStockChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'bar',
                         height: 380
                    },
                    series: [{
                              name: 'Current Stock',
                              data: @json($criticalCurrentData)
                         },
                         {
                              name: 'Reorder Level',
                              data: @json($criticalReorderData)
                         },
                    ],
                    xaxis: {
                         ...base.xaxis,
                         categories: @json($criticalLabels)
                    },
                    plotOptions: {
                         bar: {
                              borderRadius: 6,
                              horizontal: true
                         }
                    }
               });

               renderChart('#topIssuedChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'bar',
                         height: 380
                    },
                    series: [{
                         name: 'Issued Qty',
                         data: @json($topIssuedData)
                    }],
                    xaxis: {
                         ...base.xaxis,
                         categories: @json($topIssuedLabels)
                    },
                    plotOptions: {
                         bar: {
                              borderRadius: 6,
                              horizontal: true
                         }
                    }
               });

               renderChart('#issuanceStatusChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'donut',
                         height: 300
                    },
                    series: @json($issuanceStatusData),
                    labels: @json($issuanceStatusLabels)
               });

               renderChart('#transferStatusChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'donut',
                         height: 300
                    },
                    series: @json($transferStatusData),
                    labels: @json($transferStatusLabels)
               });

               renderChart('#adjustmentStatusChart', {
                    ...base,
                    chart: {
                         ...base.chart,
                         type: 'donut',
                         height: 300
                    },
                    series: @json($adjustmentStatusData),
                    labels: @json($adjustmentStatusLabels)
               });
          });
     </script>
</x-app-layout>