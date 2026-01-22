<div class="min-h-screen bg-gray-50 dark:bg-gray-900 p-6 transition-colors duration-200">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Delivery Dashboard</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Manage your deliveries for today</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Pending -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm dark:shadow-gray-900/50 p-6 border border-gray-200 dark:border-gray-700 hover:shadow-md dark:hover:shadow-gray-900/70 transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Pending</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['pending'] }}</p>
                    </div>
                    <div class="bg-yellow-100 dark:bg-yellow-900/30 rounded-full p-3">
                        <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- In Transit -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm dark:shadow-gray-900/50 p-6 border border-gray-200 dark:border-gray-700 hover:shadow-md dark:hover:shadow-gray-900/70 transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">In Transit</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['in_transit'] }}</p>
                    </div>
                    <div class="bg-blue-100 dark:bg-blue-900/30 rounded-full p-3">
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Delivered -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm dark:shadow-gray-900/50 p-6 border border-gray-200 dark:border-gray-700 hover:shadow-md dark:hover:shadow-gray-900/70 transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Delivered</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['delivered'] }}</p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900/30 rounded-full p-3">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Cancelled -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm dark:shadow-gray-900/50 p-6 border border-gray-200 dark:border-gray-700 hover:shadow-md dark:hover:shadow-gray-900/70 transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Cancelled</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['cancelled'] }}</p>
                    </div>
                    <div class="bg-red-100 dark:bg-red-900/30 rounded-full p-3">
                        <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="mb-6 bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm dark:shadow-gray-900/50 border border-gray-200 dark:border-gray-700">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input wire:model.live="search" type="text" placeholder="Search by customer name..." 
                        class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <select wire:model.live="deliveryStatus" class="border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="all">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="in_transit">In Transit</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div>
                    <select wire:model.live="perPage" class="border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="10">10 per page</option>
                        <option value="25">25 per page</option>
                        <option value="50">50 per page</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Orders List -->
        <div class="space-y-4">
            @forelse($orders as $order)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm dark:shadow-gray-900/50 border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <!-- Customer Info with Avatar -->
                            <div class="flex items-start gap-4">
                                <!-- Avatar or Initials -->
                                @if($order->customer->image)
                                    <img src="{{ asset('storage/' . $order->customer->image) }}" 
                                         alt="{{ $order->customer->first_name }}" 
                                         class="w-16 h-16 rounded-full object-cover border-2 border-gray-200 dark:border-gray-600">
                                @else
                                    <div class="w-16 h-16 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center border-2 border-indigo-200 dark:border-indigo-700">
                                        <span class="text-xl font-bold text-indigo-600 dark:text-indigo-400">
                                            {{ substr($order->customer->first_name, 0, 1) }}{{ substr($order->customer->last_name, 0, 1) }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Customer Details -->
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        {{ $order->customer->first_name }} {{ $order->customer->last_name }}
                                    </h3>
                                    <div class="mt-1 space-y-1">
                                        <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            {{ $order->customer->contact_number }}
                                        </p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            {{ $order->delivery_address }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Info -->
                            <div class="text-right">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Order #{{ $order->id }}</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">₱{{ number_format($order->total_amount, 2) }}</p>
                                <div class="mt-2 flex gap-2 justify-end">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $order->delivery_status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' : '' }}
                                        {{ $order->delivery_status === 'in_transit' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400' : '' }}
                                        {{ $order->delivery_status === 'delivered' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : '' }}
                                        {{ $order->delivery_status === 'cancelled' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' : '' }}">
                                        Delivery: {{ ucfirst(str_replace('_', ' ', $order->delivery_status)) }}
                                    </span>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        {{ $order->payment_status === 'success' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : '' }}
                                        {{ $order->payment_status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' : '' }}
                                        {{ $order->payment_status === 'decline' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' : '' }}">
                                        Payment: {{ ucfirst($order->payment_status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Order Items Summary -->
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                <span class="font-medium">Items:</span> {{ $order->orderItems->count() }} • 
                                <span class="font-medium">Payment Method:</span> {{ ucfirst($order->payment_method) }}
                            </p>
                        </div>

                        <!-- Actions -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <!-- Accept Order Button (only for unassigned orders) -->
                            @if($order->delivery_personnel_id === null)
                                <flux:button wire:click="acceptOrder({{ $order->id }})" variant="primary" class="w-full">
                                    Accept Order
                                </flux:button>
                            @endif

                            <!-- Update Delivery Status Button -->
                            @if($order->delivery_personnel_id)
                                <flux:button wire:click="openDeliveryStatusModal({{ $order->id }})" class="w-full">
                                    Update Delivery Status
                                </flux:button>
                            @endif

                            <!-- Update Payment Status Button (only for cash orders) -->
                            @if($order->payment_method === 'cash' && $order->delivery_personnel_id)
                                <flux:button wire:click="openPaymentStatusModal({{ $order->id }})" class="w-full">
                                    Update Payment
                                </flux:button>
                            @endif

                            <!-- View All Items Button -->
                            <flux:button wire:click="viewOrderItems({{ $order->id }})" variant="ghost" class="w-full">
                                View All Items
                            </flux:button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm dark:shadow-gray-900/50 p-12 text-center border border-gray-200 dark:border-gray-700">
                    <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No orders found</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">No deliveries match your current filters.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($orders->hasPages())
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <!-- Single View Order Items Modal -->
    @if($selectedOrder)
        <flux:modal name="view-order-items" class="max-w-2xl">
            <!-- Fixed Header -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-start gap-4">
                    @if($selectedOrder->customer->image)
                        <img src="{{ asset('storage/' . $selectedOrder->customer->image) }}" 
                             alt="{{ $selectedOrder->customer->first_name }}" 
                             class="w-12 h-12 rounded-full object-cover border-2 border-gray-200 dark:border-gray-600">
                    @else
                        <div class="w-12 h-12 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center border-2 border-indigo-200 dark:border-indigo-700">
                            <span class="text-lg font-bold text-indigo-600 dark:text-indigo-400">
                                {{ substr($selectedOrder->customer->first_name, 0, 1) }}{{ substr($selectedOrder->customer->last_name, 0, 1) }}
                            </span>
                        </div>
                    @endif
                    
                    <div class="flex-1">
                        <flux:heading size="lg">Order #{{ $selectedOrder->id }}</flux:heading>
                        <flux:subheading class="mt-1">{{ $selectedOrder->customer->first_name }} {{ $selectedOrder->customer->last_name }}</flux:subheading>
                        <div class="mt-2 space-y-1">
                            <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                {{ $selectedOrder->customer->contact_number }}
                            </p>
                            <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $selectedOrder->delivery_address }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scrollable Body -->
            <div class="max-h-96 overflow-y-auto p-6">
                <div class="space-y-4">
                    @foreach($selectedOrder->orderItems as $item)
                        <div class="flex items-center gap-4 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                            <img src="{{ asset('storage/' . $item->food->image) }}" 
                                 alt="{{ $item->food->name }}" 
                                 class="w-16 h-16 rounded-lg object-cover border-2 border-gray-200 dark:border-gray-600">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900 dark:text-white">{{ $item->food->name }}</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Quantity: {{ $item->quantity }} × ₱{{ number_format($item->food->price, 2) }}
                                </p>
                            </div>
                            <p class="font-semibold text-gray-900 dark:text-white">
                                ₱{{ number_format($item->quantity * $item->food->price, 2) }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between text-lg font-bold text-gray-900 dark:text-white">
                        <span>Total Amount:</span>
                        <span>₱{{ number_format($selectedOrder->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Fixed Footer -->
            <div class="flex p-6 border-t border-gray-200 dark:border-gray-700">
                <flux:spacer />
                <flux:button wire:click="closeOrderItemsModal" variant="ghost">Close</flux:button>
            </div>
        </flux:modal>
    @endif

    <!-- Update Delivery Status Modal -->
    <flux:modal name="update-delivery-status" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Update Delivery Status</flux:heading>
                <flux:subheading class="mt-2">Select the new delivery status for this order</flux:subheading>
            </div>
            
            <div>
                <flux:select wire:model="newDeliveryStatus" label="Delivery Status">
                    <option value="pending">Pending</option>
                    <option value="in_transit">In Transit</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </flux:select>
            </div>

            <div class="flex gap-3">
                <flux:spacer />
                <flux:button wire:click="$set('newDeliveryStatus', null)" variant="ghost" onclick="Flux.modal('update-delivery-status').close()">
                    Cancel
                </flux:button>
                <flux:button wire:click="updateDeliveryStatus" variant="primary">
                    Update Status
                </flux:button>
            </div>
        </div>
    </flux:modal>

    <!-- Update Payment Status Modal -->
    <flux:modal name="update-payment-status" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Update Payment Status</flux:heading>
                <flux:subheading class="mt-2">Select the new payment status for this order</flux:subheading>
            </div>
            
            <div>
                <flux:select wire:model="newPaymentStatus" label="Payment Status">
                    <option value="pending">Pending</option>
                    <option value="success">Success</option>
                    <option value="decline">Decline</option>
                </flux:select>
            </div>

            <div class="flex gap-3">
                <flux:spacer />
                <flux:button wire:click="$set('newPaymentStatus', null)" variant="ghost" onclick="Flux.modal('update-payment-status').close()">
                    Cancel
                </flux:button>
                <flux:button wire:click="updatePaymentStatus" variant="primary">
                    Update Payment
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>