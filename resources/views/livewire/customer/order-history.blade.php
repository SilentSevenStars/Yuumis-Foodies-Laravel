<div class="min-h-screen bg-gray-50 dark:bg-zinc-900 py-8 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Order History</h1>
            <p class="text-gray-600 dark:text-gray-400">Track and manage all your orders</p>
        </div>

        <!-- View Toggle Buttons -->
        <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-gray-200 dark:border-zinc-700 p-2 mb-6 inline-flex gap-2">
            <button 
                wire:click="$set('viewType', 'order_status')"
                class="px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-200
                    {{ $viewType === 'order_status' 
                        ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' 
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-zinc-700' }}">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Order Status
                </div>
            </button>
            <button 
                wire:click="$set('viewType', 'delivery_status')"
                class="px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-200
                    {{ $viewType === 'delivery_status' 
                        ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' 
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-zinc-700' }}">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                    </svg>
                    Delivery Status
                </div>
            </button>
        </div>

        <!-- Status Summary Cards - Dynamic based on viewType -->
        @if($viewType === 'order_status')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <!-- Pending Orders -->
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-yellow-900/20 dark:to-yellow-800/20 border-2 border-yellow-200 dark:border-yellow-800 rounded-2xl p-6 hover:shadow-lg transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></div>
                                <p class="text-sm font-bold text-yellow-700 dark:text-yellow-400">Pending Orders</p>
                            </div>
                            <p class="text-4xl font-bold text-yellow-800 dark:text-yellow-300">{{ $orderStatusCounts['pending'] ?? 0 }}</p>
                        </div>
                        <div class="w-16 h-16 bg-yellow-200 dark:bg-yellow-800/40 rounded-2xl flex items-center justify-center">
                            <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Accepted Orders -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 border-2 border-green-200 dark:border-green-800 rounded-2xl p-6 hover:shadow-lg transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <p class="text-sm font-bold text-green-700 dark:text-green-400">Accepted Orders</p>
                            </div>
                            <p class="text-4xl font-bold text-green-800 dark:text-green-300">{{ $orderStatusCounts['accept'] ?? 0 }}</p>
                        </div>
                        <div class="w-16 h-16 bg-green-200 dark:bg-green-800/40 rounded-2xl flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Declined Orders -->
                <div class="bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 border-2 border-red-200 dark:border-red-800 rounded-2xl p-6 hover:shadow-lg transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                <p class="text-sm font-bold text-red-700 dark:text-red-400">Declined Orders</p>
                            </div>
                            <p class="text-4xl font-bold text-red-800 dark:text-red-300">{{ $orderStatusCounts['decline'] ?? 0 }}</p>
                        </div>
                        <div class="w-16 h-16 bg-red-200 dark:bg-red-800/40 rounded-2xl flex items-center justify-center">
                            <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <!-- Pending Delivery -->
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800/20 dark:to-gray-700/20 border-2 border-gray-200 dark:border-gray-700 rounded-2xl p-6 hover:shadow-lg transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-2 h-2 bg-gray-500 rounded-full animate-pulse"></div>
                                <p class="text-xs font-bold text-gray-700 dark:text-gray-400">Pending</p>
                            </div>
                            <p class="text-3xl font-bold text-gray-800 dark:text-gray-300">{{ $deliveryStatusCounts['pending'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gray-200 dark:bg-gray-700/40 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- In Transit -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 border-2 border-blue-200 dark:border-blue-800 rounded-2xl p-6 hover:shadow-lg transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
                                <p class="text-xs font-bold text-blue-700 dark:text-blue-400">In Transit</p>
                            </div>
                            <p class="text-3xl font-bold text-blue-800 dark:text-blue-300">{{ $deliveryStatusCounts['in_transit'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-200 dark:bg-blue-800/40 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Delivered -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 border-2 border-green-200 dark:border-green-800 rounded-2xl p-6 hover:shadow-lg transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <p class="text-xs font-bold text-green-700 dark:text-green-400">Delivered</p>
                            </div>
                            <p class="text-3xl font-bold text-green-800 dark:text-green-300">{{ $deliveryStatusCounts['delivered'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-green-200 dark:bg-green-800/40 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Cancelled -->
                <div class="bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 border-2 border-red-200 dark:border-red-800 rounded-2xl p-6 hover:shadow-lg transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                <p class="text-xs font-bold text-red-700 dark:text-red-400">Cancelled</p>
                            </div>
                            <p class="text-3xl font-bold text-red-800 dark:text-red-300">{{ $deliveryStatusCounts['cancelled'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-red-200 dark:bg-red-800/40 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Search and Filter -->
        <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-gray-200 dark:border-zinc-700 p-6 mb-6 transition-all duration-200">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Search Input -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search by order ID, address, food name..."
                        class="w-full pl-12 pr-4 py-3 border border-gray-300 dark:border-zinc-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-zinc-700 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-all">
                </div>

                <!-- Status Filter - Dynamic based on viewType -->
                <div class="relative">
                    @if($viewType === 'order_status')
                        <select 
                            wire:model.live="statusFilter"
                            class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-zinc-700 dark:text-white appearance-none transition-all">
                            <option value="all">All Order Status</option>
                            <option value="pending">Pending</option>
                            <option value="accept">Accepted</option>
                            <option value="decline">Declined</option>
                        </select>
                    @else
                        <select 
                            wire:model.live="statusFilter"
                            class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-zinc-700 dark:text-white appearance-none transition-all">
                            <option value="all">All Delivery Status</option>
                            <option value="pending">Pending</option>
                            <option value="in_transit">In Transit</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    @endif
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders List -->
        @if($orders->isEmpty())
            <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-gray-200 dark:border-zinc-700 p-16 text-center transition-all duration-200">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 dark:bg-zinc-700 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                        @if(!empty($search) || $statusFilter !== 'all')
                            No orders found
                        @else
                            No orders yet
                        @endif
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-8">
                        @if(!empty($search) || $statusFilter !== 'all')
                            Try adjusting your search or filter criteria
                        @else
                            Start ordering some delicious food!
                        @endif
                    </p>
                    @if(empty($search) && $statusFilter === 'all')
                        <a href="{{ route('menu') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition-all shadow-lg shadow-blue-600/30 hover:shadow-blue-700/40">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Browse Menu
                        </a>
                    @endif
                </div>
            </div>
        @else
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-gray-200 dark:border-zinc-700 p-6 hover:shadow-lg transition-all duration-200">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-3 mb-3">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                                        Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                                    </h3>
                                    
                                    @if($order->order_status === 'pending')
                                        <span class="px-3 py-1.5 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400 text-xs font-bold rounded-full flex items-center gap-1">
                                            <div class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></div>
                                            Pending
                                        </span>
                                    @elseif($order->order_status === 'accept')
                                        <span class="px-3 py-1.5 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400 text-xs font-bold rounded-full flex items-center gap-1">
                                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                            Accepted
                                        </span>
                                    @else
                                        <span class="px-3 py-1.5 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400 text-xs font-bold rounded-full flex items-center gap-1">
                                            <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                            Declined
                                        </span>
                                    @endif

                                    @if($order->delivery_status === 'pending')
                                        <span class="px-3 py-1.5 bg-gray-100 dark:bg-gray-700/50 text-gray-800 dark:text-gray-400 text-xs font-bold rounded-full">
                                            📦 Pending
                                        </span>
                                    @elseif($order->delivery_status === 'in_transit')
                                        <span class="px-3 py-1.5 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 text-xs font-bold rounded-full">
                                            🚚 In Transit
                                        </span>
                                    @elseif($order->delivery_status === 'delivered')
                                        <span class="px-3 py-1.5 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400 text-xs font-bold rounded-full">
                                            ✓ Delivered
                                        </span>
                                    @else
                                        <span class="px-3 py-1.5 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400 text-xs font-bold rounded-full">
                                            ✕ Cancelled
                                        </span>
                                    @endif

                                    @if($order->payment_status === 'success')
                                        <span class="px-3 py-1.5 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-400 text-xs font-bold rounded-full">
                                            💳 Paid
                                        </span>
                                    @elseif($order->payment_status === 'pending')
                                        <span class="px-3 py-1.5 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400 text-xs font-bold rounded-full">
                                            ⏳ Payment Pending
                                        </span>
                                    @else
                                        <span class="px-3 py-1.5 bg-gray-100 dark:bg-gray-700/50 text-gray-800 dark:text-gray-400 text-xs font-bold rounded-full">
                                            Payment Declined
                                        </span>
                                    @endif
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                                    <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span>Ordered: <span class="font-semibold text-gray-900 dark:text-white">{{ $order->created_at->format('M d, Y') }}</span></span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                                        </svg>
                                        <span>Delivery: <span class="font-semibold text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($order->delivery_date)->format('M d, Y') }}</span></span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                        </svg>
                                        <span><span class="font-semibold text-gray-900 dark:text-white">{{ ucfirst($order->payment_method) }}</span></span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                        <span><span class="font-semibold text-gray-900 dark:text-white">{{ $order->orderItems->count() }}</span> items</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-4 lg:flex-col lg:items-end">
                                <div class="text-right">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Amount</p>
                                    <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-500">
                                        ₱{{ number_format($order->total_amount, 2) }}
                                    </p>
                                </div>

                                <button 
                                    wire:click="viewOrderDetails({{ $order->id }})"
                                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-all font-semibold text-sm whitespace-nowrap shadow-lg shadow-blue-600/30 hover:shadow-blue-700/40 hover:scale-105">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
        <!-- Order Details Modal -->
        @if($selectedOrder)
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 z-50" 
                 x-data 
                 @click.self="$wire.closeModal()">
                <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                    <div class="sticky top-0 bg-white dark:bg-zinc-800 border-b border-gray-200 dark:border-zinc-700 p-6 flex items-center justify-between z-10">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                                Order #{{ str_pad($selectedOrder->id, 6, '0', STR_PAD_LEFT) }}
                            </h2>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                Placed on {{ $selectedOrder->created_at->format('M d, Y \a\t g:i A') }}
                            </p>
                        </div>
                        <button wire:click="closeModal" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-zinc-700 rounded-lg transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-zinc-700/50 dark:to-zinc-700/30 rounded-xl p-4 border border-gray-200 dark:border-zinc-600">
                                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">Order Status</p>
                                <p class="font-bold text-gray-900 dark:text-white text-lg capitalize">{{ $selectedOrder->order_status }}</p>
                            </div>
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-zinc-700/50 dark:to-zinc-700/30 rounded-xl p-4 border border-gray-200 dark:border-zinc-600">
                                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">Delivery Status</p>
                                <p class="font-bold text-gray-900 dark:text-white text-lg capitalize">{{ str_replace('_', ' ', $selectedOrder->delivery_status) }}</p>
                            </div>
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-zinc-700/50 dark:to-zinc-700/30 rounded-xl p-4 border border-gray-200 dark:border-zinc-600">
                                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">Payment Status</p>
                                <p class="font-bold text-gray-900 dark:text-white text-lg capitalize">{{ $selectedOrder->payment_status }}</p>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-xl p-6 border border-blue-200 dark:border-blue-800">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">Delivery Information</h3>
                            </div>
                            <div class="space-y-3 text-sm">
                                <div>
                                    <span class="text-gray-600 dark:text-gray-400 font-medium">Address:</span>
                                    <p class="text-gray-900 dark:text-white font-semibold mt-1">{{ $selectedOrder->delivery_address }}</p>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <span class="text-gray-600 dark:text-gray-400 font-medium">Delivery Date:</span>
                                        <p class="text-gray-900 dark:text-white font-semibold">{{ \Carbon\Carbon::parse($selectedOrder->delivery_date)->format('M d, Y') }}</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600 dark:text-gray-400 font-medium">Payment Method:</span>
                                        <p class="text-gray-900 dark:text-white font-semibold capitalize">{{ $selectedOrder->payment_method }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">Order Items ({{ $selectedOrder->orderItems->count() }})</h3>
                            </div>
                            <div class="space-y-3">
                                @foreach($selectedOrder->orderItems as $item)
                                    <div class="flex gap-4 p-4 bg-gray-50 dark:bg-zinc-700/50 rounded-xl border border-gray-200 dark:border-zinc-600">
                                        <img src="{{ asset('storage/' . $item->food->image) }}" alt="{{ $item->food->name }}" class="w-24 h-24 object-cover rounded-lg bg-white dark:bg-zinc-800 flex-shrink-0">
                                        <div class="flex-1">
                                            <h4 class="font-bold text-gray-900 dark:text-white text-lg">{{ $item->food->name }}</h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Quantity: <span class="font-semibold text-gray-900 dark:text-white">{{ $item->quantity }}</span></p>
                                            @php
                                                $price = $item->food->price;
                                                $discount = $item->food->discount;
                                                $finalPrice = $discount ? $price - ($price * ($discount / 100)) : $price;
                                            @endphp
                                            <div class="mt-2 flex items-baseline gap-2">
                                                <span class="text-base font-bold text-emerald-600 dark:text-emerald-500">₱{{ number_format($finalPrice, 2) }}</span>
                                                <span class="text-sm text-gray-500 dark:text-gray-400">×</span>
                                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ $item->quantity }}</span>
                                                <span class="text-sm text-gray-500 dark:text-gray-400">=</span>
                                                <span class="text-base font-bold text-gray-900 dark:text-white">₱{{ number_format($finalPrice * $item->quantity, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-emerald-50 to-blue-50 dark:from-emerald-900/20 dark:to-blue-900/20 rounded-xl p-6 border-2 border-emerald-200 dark:border-emerald-800">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-gray-900 dark:text-white">Total Amount</span>
                                <span class="text-3xl font-bold bg-gradient-to-r from-emerald-600 to-blue-600 bg-clip-text text-transparent">₱{{ number_format($selectedOrder->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>