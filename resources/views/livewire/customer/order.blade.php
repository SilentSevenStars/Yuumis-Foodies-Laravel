<div class="min-h-screen bg-gray-50 dark:bg-zinc-900 py-8 transition-colors duration-200"
    x-data="{
        confirmOrder() {
            Swal.fire({
                title: 'Confirm Your Order',
                text: 'Are you sure you want to place this order?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, place order!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $wire.placeOrder();
                }
            });
        }
    }"
    @swal:success.window="Swal.fire({ icon:'success', title: $event.detail.message, timer:2000, showConfirmButton:false })"
    @swal:error.window="Swal.fire({ icon:'error', title: $event.detail.message, timer:2000, showConfirmButton:false })">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('cart') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-lg hover:bg-gray-50 dark:hover:bg-zinc-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Cart
            </a>
        </div>

        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Checkout</h1>
            <p class="text-gray-600 dark:text-gray-400">Complete your order details below</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- LEFT SIDE - Order Form -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Delivery Information Card -->
                <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-gray-200 dark:border-zinc-700 p-6 transition-all duration-200">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Delivery Information</h2>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Where should we deliver your order?</p>
                        </div>
                    </div>
                    
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Delivery Address <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <textarea 
                                    wire:model="delivery_address"
                                    rows="3"
                                    class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-zinc-700 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-all"
                                    placeholder="Enter your complete delivery address (House no., Street, Barangay, City)"></textarea>
                                <div class="absolute top-3 right-3">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                </div>
                            </div>
                            @error('delivery_address')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Delivery Date <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="date" 
                                    wire:model="delivery_date"
                                    min="{{ now()->addDay()->format('Y-m-d') }}"
                                    class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-zinc-700 dark:text-white transition-all">
                                <div class="absolute top-3.5 right-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                            @error('delivery_date')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Delivery starts from tomorrow onwards
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Payment Method Card -->
                <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-gray-200 dark:border-zinc-700 p-6 transition-all duration-200">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Payment Method</h2>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Choose your preferred payment option</p>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <label class="relative flex items-start p-5 border-2 rounded-xl cursor-pointer transition-all duration-200 group
                            {{ $payment_method === 'cash' ? 'border-blue-600 bg-blue-50 dark:bg-blue-900/20 shadow-md shadow-blue-600/10' : 'border-gray-300 dark:border-zinc-600 hover:border-blue-400 dark:hover:border-blue-500 hover:shadow-md' }}">
                            <input 
                                type="radio" 
                                wire:model="payment_method" 
                                value="cash"
                                class="mt-1 w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <div class="ml-4 flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-bold text-gray-900 dark:text-white text-base">Cash on Delivery</span>
                                    @if($payment_method === 'cash')
                                        <span class="px-2 py-0.5 text-xs font-semibold text-blue-700 dark:text-blue-400 bg-blue-100 dark:bg-blue-900/40 rounded-full">Selected</span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Pay with cash when you receive your order</p>
                                <div class="mt-2 flex items-center gap-2 text-xs text-emerald-600 dark:text-emerald-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Most convenient option
                                </div>
                            </div>
                        </label>

                        <label class="relative flex items-start p-5 border-2 rounded-xl cursor-pointer transition-all duration-200 group
                            {{ $payment_method === 'gcash' ? 'border-blue-600 bg-blue-50 dark:bg-blue-900/20 shadow-md shadow-blue-600/10' : 'border-gray-300 dark:border-zinc-600 hover:border-blue-400 dark:hover:border-blue-500 hover:shadow-md' }}">
                            <input 
                                type="radio" 
                                wire:model="payment_method" 
                                value="gcash"
                                class="mt-1 w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <div class="ml-4 flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-bold text-gray-900 dark:text-white text-base">GCash</span>
                                    @if($payment_method === 'gcash')
                                        <span class="px-2 py-0.5 text-xs font-semibold text-blue-700 dark:text-blue-400 bg-blue-100 dark:bg-blue-900/40 rounded-full">Selected</span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Pay instantly via GCash mobile wallet</p>
                                <div class="mt-2 flex items-center gap-2 text-xs text-blue-600 dark:text-blue-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    Fast & secure
                                </div>
                            </div>
                        </label>

                        <label class="relative flex items-start p-5 border-2 rounded-xl cursor-pointer transition-all duration-200 group
                            {{ $payment_method === 'card' ? 'border-blue-600 bg-blue-50 dark:bg-blue-900/20 shadow-md shadow-blue-600/10' : 'border-gray-300 dark:border-zinc-600 hover:border-blue-400 dark:hover:border-blue-500 hover:shadow-md' }}">
                            <input 
                                type="radio" 
                                wire:model="payment_method" 
                                value="card"
                                class="mt-1 w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <div class="ml-4 flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-bold text-gray-900 dark:text-white text-base">Credit/Debit Card</span>
                                    @if($payment_method === 'card')
                                        <span class="px-2 py-0.5 text-xs font-semibold text-blue-700 dark:text-blue-400 bg-blue-100 dark:bg-blue-900/40 rounded-full">Selected</span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Pay securely with Visa, Mastercard, or other cards</p>
                                <div class="mt-2 flex items-center gap-3">
                                    <div class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                        SSL secured
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Order Items Card -->
                <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-gray-200 dark:border-zinc-700 p-6 transition-all duration-200">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600 dark:text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Order Items</h2>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ count($items) }} {{ count($items) === 1 ? 'item' : 'items' }} in your order</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        @foreach ($items as $item)
                            @php
                                $price = $item['food']['price'];
                                $discount = $item['food']['discount'];
                                $finalPrice = $discount ? $price - ($price * ($discount / 100)) : $price;
                            @endphp

                            <div class="flex gap-4 p-4 bg-gray-50 dark:bg-zinc-700/50 rounded-xl border border-gray-200 dark:border-zinc-600 hover:shadow-md transition-all duration-200">
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $item['food']['image']) }}"
                                         alt="{{ $item['food']['name'] }}"
                                         class="w-24 h-24 object-contain rounded-lg bg-white dark:bg-zinc-800 flex-shrink-0 transition-transform duration-200 group-hover:scale-105">
                                    @if($discount)
                                        <span class="absolute -top-2 -right-2 px-2 py-1 text-xs font-bold text-white bg-red-500 rounded-full shadow-lg">
                                            -{{ $discount }}%
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-gray-900 dark:text-white mb-1 truncate">{{ $item['food']['name'] }}</h3>
                                    
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Quantity:</span>
                                        <span class="px-2 py-0.5 text-sm font-semibold text-blue-700 dark:text-blue-400 bg-blue-100 dark:bg-blue-900/40 rounded">
                                            {{ $item['quantity'] }}
                                        </span>
                                    </div>

                                    <div class="flex items-baseline gap-2">
                                        @if($discount)
                                            <span class="text-lg font-bold text-emerald-600 dark:text-emerald-500">
                                                ₱{{ number_format($finalPrice, 2) }}
                                            </span>
                                            <span class="text-sm line-through text-gray-400 dark:text-gray-500">
                                                ₱{{ number_format($price, 2) }}
                                            </span>
                                        @else
                                            <span class="text-lg font-bold text-gray-900 dark:text-white">
                                                ₱{{ number_format($price, 2) }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-2 pt-2 border-t border-gray-200 dark:border-zinc-600">
                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                            Subtotal: 
                                            <span class="text-emerald-600 dark:text-emerald-500">
                                                ₱{{ number_format($finalPrice * $item['quantity'], 2) }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE - Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-zinc-800 shadow-xl rounded-2xl p-6 border border-gray-200 dark:border-zinc-700 sticky top-4 transition-all duration-200">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Order Summary</h2>
                    </div>

                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center p-4 bg-gray-50 dark:bg-zinc-700/50 rounded-xl">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Items ({{ count($items) }})</span>
                            </div>
                            <span class="text-base font-bold text-gray-900 dark:text-white">₱{{ number_format($total_amount, 2) }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl border border-emerald-200 dark:border-emerald-800">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                </svg>
                                <span class="text-sm font-medium text-emerald-700 dark:text-emerald-300">Delivery Fee</span>
                            </div>
                            <span class="text-base font-bold text-emerald-600 dark:text-emerald-500">FREE</span>
                        </div>
                        
                        <div class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-blue-900/20 dark:to-purple-900/20 rounded-xl p-5 border-2 border-blue-200 dark:border-blue-800">
                            <div class="flex justify-between items-baseline mb-1">
                                <span class="text-base font-bold text-gray-900 dark:text-white">Total Amount</span>
                            </div>
                            <div class="text-right">
                                <span class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                                    ₱{{ number_format($total_amount, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <button 
                        @click="confirmOrder()"
                        class="w-full py-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-xl text-base font-bold transition-all duration-200 flex items-center justify-center gap-2 shadow-lg shadow-blue-600/30 hover:shadow-blue-700/40 hover:scale-[1.02]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Place Order Now
                    </button>

                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-zinc-700">
                        <div class="flex items-start gap-3 text-xs text-gray-600 dark:text-gray-400">
                            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-gray-700 dark:text-gray-300 mb-1">Safe & Secure</p>
                                <p>By placing this order, you agree to our terms and conditions. Your information is protected.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>