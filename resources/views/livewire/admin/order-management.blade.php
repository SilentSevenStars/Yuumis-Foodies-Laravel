<div class="p-6 min-h-screen" 
     x-data="{
    showSuccess(message) {
        Swal.fire({ icon: 'success', title: 'Success', text: message });
    },
    confirmDelete(id) {
        Swal.fire({ title: 'Confirm delete?', icon: 'warning' })
        .then(r => { if (r.isConfirmed) $wire.dispatch('confirm-delete', { orderId: id }) });
    }
}" 
    x-init="
        @if (session()->has('success'))
            showSuccess('{{ session('success') }}');
        @endif
    "
    @order-updated.window="showSuccess('Order updated successfully.')"
    @order-deleted.window="showSuccess('Order deleted successfully.')">

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Order Management</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage all customer orders</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Pending Orders -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Pending Orders</p>
                    <p class="text-3xl font-bold mt-2 text-yellow-600 dark:text-yellow-400">{{ $stats['pending'] }}</p>
                </div>
                <div class="p-3 rounded-full bg-yellow-100 dark:bg-yellow-900/30">
                    <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Accepted Orders -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Accepted Orders</p>
                    <p class="text-3xl font-bold mt-2 text-green-600 dark:text-green-400">{{ $stats['accepted'] }}</p>
                </div>
                <div class="p-3 rounded-full bg-green-100 dark:bg-green-900/30">
                    <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Declined Orders -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Declined Orders</p>
                    <p class="text-3xl font-bold mt-2 text-red-600 dark:text-red-400">{{ $stats['declined'] }}</p>
                </div>
                <div class="p-3 rounded-full bg-red-100 dark:bg-red-900/30">
                    <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Revenue</p>
                    <p class="text-3xl font-bold mt-2 text-blue-600 dark:text-blue-400">₱{{ number_format($stats['total_revenue'], 2) }}</p>
                </div>
                <div class="p-3 rounded-full bg-blue-100 dark:bg-blue-900/30">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="mb-6 bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-1">
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search customer..."
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                </div>
            </div>

            <!-- Order Status Filter -->
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Order Status</label>
                <select wire:model.live="statusFilter"
                    class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="accept">Accepted</option>
                    <option value="decline">Declined</option>
                </select>
            </div>

            <!-- Payment Status Filter -->
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Payment Status</label>
                <select wire:model.live="paymentStatusFilter"
                    class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Payments</option>
                    <option value="pending">Pending</option>
                    <option value="success">Success</option>
                    <option value="decline">Declined</option>
                </select>
            </div>

            <!-- Date Filter -->
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Date</label>
                <input wire:model.live="dateFilter" type="date"
                    class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Items</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Order Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Payment</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($orders as $order)
                    <tr wire:key="order-{{ $order->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900 dark:text-gray-200">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm font-medium text-gray-900 dark:text-gray-200">{{ $order->customer->full_name }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $order->customer->contact_number }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex -space-x-2">
                                @foreach($order->orderItems->take(3) as $item)
                                @if($item->food->image)
                                <img src="{{ Storage::url($item->food->image) }}" alt="{{ $item->food->name }}"
                                    class="w-8 h-8 rounded-full border-2 border-white dark:border-gray-800" title="{{ $item->food->name }}">
                                @endif
                                @endforeach
                                @if($order->orderItems->count() > 3)
                                <span class="flex items-center justify-center w-8 h-8 rounded-full text-xs font-medium border-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 border-white dark:border-gray-800">+{{ $order->orderItems->count() - 3 }}</span>
                                @endif
                            </div>
                            <div class="text-xs mt-1 text-gray-500 dark:text-gray-400">{{ $order->orderItems->count() }} item(s)</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-semibold text-green-600 dark:text-green-400">{{ $order->formatted_total }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($order->order_status === 'pending')
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400">Pending</span>
                            @elseif($order->order_status === 'accept')
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400">Accepted</span>
                            @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400">Declined</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($order->payment_status === 'pending')
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400">Pending</span>
                            @elseif($order->payment_status === 'success')
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400">Success</span>
                            @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400">Declined</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-2">
                                <flux:modal.trigger name="view-order-{{ $order->id }}">
                                    <button wire:click="viewOrder({{ $order->id }})"
                                        class="text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors p-1.5 rounded">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </flux:modal.trigger>
                                <flux:modal.trigger name="edit-order-{{ $order->id }}">
                                    <button wire:click="editOrder({{ $order->id }})"
                                        class="text-green-600 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/30 transition-colors p-1.5 rounded">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                </flux:modal.trigger>
                                <button @click="confirmDelete({{ $order->id }})"
                                    class="text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 transition-colors p-1.5 rounded">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-16 h-16 mb-4 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="text-lg font-medium text-gray-500 dark:text-gray-400">No orders found</p>
                                <p class="text-sm mt-1 text-gray-400 dark:text-gray-500">Orders will appear here once customers place them</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">{{ $orders->links() }}</div>
        @endif
    </div>

    @foreach($orders as $order)
    <!-- View Order Modal -->
    <flux:modal name="view-order-{{ $order->id }}" class="md:w-[800px]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Order Details #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</flux:heading>
                <flux:subheading>Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</flux:subheading>
            </div>

            <!-- Customer Info -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <h3 class="font-semibold mb-3 text-gray-900 dark:text-white">Customer Information</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Name</p>
                        <p class="font-medium text-gray-900 dark:text-gray-200">{{ $order->customer->full_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Contact</p>
                        <p class="font-medium text-gray-900 dark:text-gray-200">{{ $order->customer->contact_number }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Delivery Address</p>
                        <p class="font-medium text-gray-900 dark:text-gray-200">{{ $order->delivery_address }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div>
                <h3 class="font-semibold mb-3 text-gray-900 dark:text-white">Order Items</h3>
                <div class="space-y-3">
                    @foreach($order->orderItems as $item)
                    <div class="flex items-center gap-4 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        @if($item->food->image)
                        <img src="{{ Storage::url($item->food->image) }}" alt="{{ $item->food->name }}" class="w-16 h-16 object-cover rounded-lg">
                        @else
                        <div class="w-16 h-16 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        @endif
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900 dark:text-gray-200">{{ $item->food->name }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $item->formatted_unit_price }} × {{ $item->quantity }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-green-600 dark:text-green-400">{{ $item->formatted_subtotal }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-600 dark:text-gray-400">Payment Method:</span>
                    <span class="font-medium text-gray-900 dark:text-gray-200">{{ $order->payment_method }}</span>
                </div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-600 dark:text-gray-400">Delivery Date:</span>
                    <span class="font-medium text-gray-900 dark:text-gray-200">{{ $order->delivery_date->format('F d, Y') }}</span>
                </div>
                @if($order->deliveryPersonnel)
                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-600 dark:text-gray-400">Delivery Personnel:</span>
                    <span class="font-medium text-gray-900 dark:text-gray-200">{{ $order->deliveryPersonnel->full_name }}</span>
                </div>
                @endif
                <div class="flex justify-between items-center text-lg font-bold pt-2 border-t border-gray-200 dark:border-gray-700">
                    <span class="text-gray-900 dark:text-white">Total Amount:</span>
                    <span class="text-green-600 dark:text-green-400">{{ $order->formatted_total }}</span>
                </div>
            </div>

            <!-- Status Badges -->
            <div class="flex gap-4">
                <div class="flex-1">
                    <p class="text-sm mb-1 text-gray-600 dark:text-gray-400">Order Status</p>
                    @if($order->order_status === 'pending')
                    <span class="px-3 py-1.5 text-sm font-semibold rounded-full bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400">Pending</span>
                    @elseif($order->order_status === 'accept')
                    <span class="px-3 py-1.5 text-sm font-semibold rounded-full bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400">Accepted</span>
                    @else
                    <span class="px-3 py-1.5 text-sm font-semibold rounded-full bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400">Declined</span>
                    @endif
                </div>
                <div class="flex-1">
                    <p class="text-sm mb-1 text-gray-600 dark:text-gray-400">Payment Status</p>
                    @if($order->payment_status === 'pending')
                    <span class="px-3 py-1.5 text-sm font-semibold rounded-full bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400">Pending</span>
                    @elseif($order->payment_status === 'success')
                    <span class="px-3 py-1.5 text-sm font-semibold rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400">Success</span>
                    @else
                    <span class="px-3 py-1.5 text-sm font-semibold rounded-full bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400">Declined</span>
                    @endif
                </div>
            </div>
        </div>
    </flux:modal>

    <!-- Edit Order Modal -->
    <flux:modal name="edit-order-{{ $order->id }}" class="md:w-[600px]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Edit Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</flux:heading>
                <flux:subheading>Update order status and assignment</flux:subheading>
            </div>

            <form wire:submit.prevent="updateOrder" class="space-y-4">
                <!-- Order Status -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Order Status</label>
                    <select wire:model.live="editOrderStatus"
                        class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="pending">Pending</option>
                        <option value="accept">Accept</option>
                        <option value="decline">Decline</option>
                    </select>
                </div>

                <!-- Payment Status -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Payment Status</label>
                    <select wire:model="editPaymentStatus"
                        class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="pending">Pending</option>
                        <option value="success">Success</option>
                        <option value="decline">Decline</option>
                    </select>
                </div>

                <!-- Delivery Personnel (only when accepted) -->
                @if($editOrderStatus === 'accept')
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Assign Delivery Personnel</label>
                    <select wire:model="editDeliveryPersonnelId"
                        class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Delivery Personnel (Optional)</option>
                        @foreach($deliveryPersonnels as $personnel)
                        <option value="{{ $personnel->id }}">{{ $personnel->full_name }} - {{ $personnel->vehicle->type }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs mt-1 text-gray-500 dark:text-gray-400">You can assign a delivery personnel now or later</p>
                </div>
                @endif

                <!-- Summary -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <h4 class="font-medium mb-2 text-gray-900 dark:text-white">Order Summary</h4>
                    <div class="space-y-1 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Customer:</span>
                            <span class="text-gray-900 dark:text-gray-200">{{ $order->customer->full_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Items:</span>
                            <span class="text-gray-900 dark:text-gray-200">{{ $order->orderItems->count() }} item(s)</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-gray-200 dark:border-gray-600">
                            <span class="font-semibold text-gray-900 dark:text-white">Total:</span>
                            <span class="font-semibold text-green-600 dark:text-green-400">{{ $order->formatted_total }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <flux:modal.trigger name="edit-order-{{ $order->id }}">
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.trigger>
                    <flux:button type="submit" variant="primary">Update Order</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
    @endforeach
</div>