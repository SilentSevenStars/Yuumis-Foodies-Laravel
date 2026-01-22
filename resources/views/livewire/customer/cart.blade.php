<div class="min-h-screen bg-gray-50 dark:bg-zinc-900 py-8 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" 
            x-data="{
                confirmDelete(id) {
                    Swal.fire({
                        title: 'Remove this item?',
                        text: 'This item will be removed from your cart.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, remove it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $wire.deleteItem(id);
                        }
                    });
                }
            }"
            @swal:success.window="Swal.fire({ icon:'success', title: $event.detail.message, timer:1500, showConfirmButton:false })"
            @swal:error.window="Swal.fire({ icon:'error', title: $event.detail.message, timer:1500, showConfirmButton:false })">

            <!-- LEFT SIDE – Cart items -->
            <div class="lg:col-span-2 space-y-4">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Shopping Cart</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                            {{ count($items) }} {{ count($items) === 1 ? 'item' : 'items' }} in your cart
                        </p>
                    </div>
                </div>

                @forelse ($items as $item)
                <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-gray-200 dark:border-zinc-700 p-6 hover:shadow-lg transition-all duration-200">
                    <div class="flex flex-col sm:flex-row gap-6">
                        
                        <!-- Checkbox & Image -->
                        <div class="flex items-start gap-4">
                            <div class="mt-1.5">
                                <flux:checkbox 
                                    wire:model.live="checkedItems.{{ $item['id'] }}"
                                    class="w-5 h-5"
                                />
                            </div>
                            
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $item['food']['image']) }}"
                                     alt="{{ $item['food']['name'] }}"
                                     class="w-24 h-24 sm:w-28 sm:h-28 object-contain rounded-xl bg-gray-100 dark:bg-zinc-700 flex-shrink-0 transition-transform duration-200 group-hover:scale-105">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 dark:group-hover:bg-white/5 rounded-xl transition-colors duration-200"></div>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-col h-full justify-between">
                                <!-- Product Info -->
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                        {{ $item['food']['name'] }}
                                    </h3>

                                    @php
                                        $price = $item['food']['price'];
                                        $discount = $item['food']['discount'];
                                        $finalPrice = $discount
                                            ? $price - ($price * ($discount / 100))
                                            : $price;
                                    @endphp

                                    <!-- Price -->
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($discount)
                                            <span class="text-2xl font-bold text-emerald-600 dark:text-emerald-500">
                                                ₱{{ number_format($finalPrice, 2) }}
                                            </span>
                                            <span class="text-sm line-through text-gray-400 dark:text-gray-500">
                                                ₱{{ number_format($price, 2) }}
                                            </span>
                                            <span class="text-xs font-semibold text-white bg-red-500 px-2.5 py-1 rounded-full">
                                                -{{ $discount }}%
                                            </span>
                                        @else
                                            <span class="text-2xl font-bold text-gray-900 dark:text-white">
                                                ₱{{ number_format($price, 2) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Quantity Controls & Actions -->
                                <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Qty:</span>
                                        <div class="flex items-center gap-1 bg-gray-100 dark:bg-zinc-700 rounded-lg p-1">
                                            <button 
                                                wire:click="updateQuantity({{ $item['id'] }}, 'minus')"
                                                class="w-9 h-9 flex items-center justify-center bg-white dark:bg-zinc-600 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-zinc-500 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                                @if($item['quantity'] <= 1) disabled @endif>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                                </svg>
                                            </button>

                                            <span class="text-lg font-semibold text-gray-900 dark:text-white min-w-[3rem] text-center">
                                                {{ $item['quantity'] }}
                                            </span>

                                            <button 
                                                wire:click="updateQuantity({{ $item['id'] }}, 'plus')"
                                                class="w-9 h-9 flex items-center justify-center bg-white dark:bg-zinc-600 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-zinc-500 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between sm:justify-end gap-4">
                                        <div class="text-right">
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Subtotal</p>
                                            <p class="text-xl font-bold text-emerald-600 dark:text-emerald-500">
                                                ₱{{ number_format($finalPrice * $item['quantity'], 2) }}
                                            </p>
                                        </div>

                                        <button 
                                            @click="confirmDelete({{ $item['id'] }})"
                                            class="p-2.5 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/30 text-red-600 dark:text-red-500 rounded-lg transition-colors group">
                                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                    <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-gray-200 dark:border-zinc-700 p-16 text-center">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 dark:bg-zinc-700 rounded-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Your cart is empty</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-8">Looks like you haven't added any items to your cart yet. Browse our menu and find something delicious!</p>
                            <a href="{{ route('menu') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition-colors shadow-lg shadow-blue-600/30 hover:shadow-blue-700/40">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Browse Menu
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- RIGHT SIDE – Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-zinc-800 shadow-xl rounded-2xl p-6 border border-gray-200 dark:border-zinc-700 sticky top-4">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Order Summary
                    </h2>

                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center p-4 bg-gray-50 dark:bg-zinc-700/50 rounded-xl">
                            <div class="flex items-center gap-2">
                                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Selected Items</span>
                            </div>
                            <span class="text-lg font-bold text-gray-900 dark:text-white">{{ count(array_filter($checkedItems)) }}</span>
                        </div>
                        
                        <div class="border-t border-gray-200 dark:border-zinc-700 pt-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-base text-gray-600 dark:text-gray-400">Subtotal</span>
                                <span class="text-base font-semibold text-gray-900 dark:text-white">
                                    ₱{{ number_format($totalPrice, 2) }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-base text-gray-600 dark:text-gray-400">Delivery Fee</span>
                                <span class="text-base font-semibold text-emerald-600 dark:text-emerald-500">Free</span>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-emerald-50 to-blue-50 dark:from-emerald-900/20 dark:to-blue-900/20 rounded-xl p-4 border border-emerald-200 dark:border-emerald-800">
                            <div class="flex justify-between items-baseline">
                                <span class="text-lg font-bold text-gray-900 dark:text-white">Total</span>
                                <span class="text-3xl font-bold text-emerald-600 dark:text-emerald-500">
                                    ₱{{ number_format($totalPrice, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <button 
                        wire:click="proceedToCheckout"
                        @if(count(array_filter($checkedItems)) === 0) disabled @endif
                        class="w-full py-4 rounded-xl text-base font-bold transition-all duration-200 flex items-center justify-center gap-2
                               @if(count(array_filter($checkedItems)) > 0)
                                   bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white shadow-lg shadow-blue-600/30 hover:shadow-blue-700/40 hover:scale-[1.02]
                               @else
                                   bg-gray-200 dark:bg-zinc-700 text-gray-400 dark:text-zinc-500 cursor-not-allowed
                               @endif">
                        @if(count(array_filter($checkedItems)) > 0)
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        @endif
                        Proceed to Checkout
                    </button>

                    @if(count(array_filter($checkedItems)) === 0)
                        <p class="text-xs text-center text-gray-500 dark:text-gray-400 mt-3">
                            <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Select at least one item to continue
                        </p>
                    @endif

                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-zinc-700">
                        <div class="flex items-start gap-3 text-xs text-gray-600 dark:text-gray-400">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-gray-700 dark:text-gray-300 mb-1">Secure Checkout</p>
                                <p>Your payment information is protected and encrypted</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>