<div class="min-h-screen bg-gradient-to-br from-zinc-50 to-zinc-100 dark:from-zinc-950 dark:to-zinc-900 py-8 px-4 transition-colors duration-300">
    <div class="max-w-7xl mx-auto space-y-8">

        <!-- HEADER with Theme Toggle -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold text-zinc-900 dark:text-white">Our Menu</h1>
                <p class="text-zinc-600 dark:text-zinc-400 mt-2">
                    @if($sortBy === 'recommended' && Auth::check())
                        <span class="inline-flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            Personalized recommendations based on your preferences
                        </span>
                    @else
                        Discover delicious food from our collection
                    @endif
                </p>
            </div>
            
            <!-- Theme Toggle Button -->
            <div class="flex items-center gap-3">
                <flux:navbar.item icon="sun" icon-variant="mini" href="?dark" class="dark:hidden" />
                <flux:navbar.item icon="moon" icon-variant="mini" href="?light" class="hidden dark:block" />
            </div>
        </div>

        <!-- SEARCH & FILTERS -->
        <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-xl p-6 border border-zinc-200 dark:border-zinc-800 transition-colors duration-300">
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Search Bar -->
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        wire:model.live.debounce.500ms="search" 
                        placeholder="Search for food..."
                        class="w-full pl-12 pr-4 py-3 rounded-xl border border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 text-zinc-900 dark:text-white placeholder-zinc-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                    />
                </div>

                <!-- Sort Dropdown -->
                <select 
                    wire:model.live="sortBy"
                    class="px-4 py-3 rounded-xl border border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 text-zinc-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                >
                    <option value="recommended">✨ Recommended</option>
                    <option value="popular">🔥 Most Popular</option>
                    <option value="price_asc">💰 Price: Low to High</option>
                    <option value="price_desc">💎 Price: High to Low</option>
                    <option value="newest">🆕 Newest First</option>
                </select>

                @if($search || $selectedCategory || $sortBy !== 'recommended')
                <button 
                    wire:click="clearFilters" 
                    class="px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-xl font-medium transition-all duration-300 hover:scale-105 shadow-lg hover:shadow-xl"
                >
                    Clear All
                </button>
                @endif
            </div>
        </div>

        <!-- CATEGORY CHIPS -->
        <div class="overflow-x-auto pb-2 scrollbar-thin scrollbar-thumb-zinc-300 dark:scrollbar-thumb-zinc-700">
            <div class="flex gap-3 min-w-max">
                @foreach ($categories as $cat)
                <button 
                    wire:click="selectCategory({{ $cat->id }})" 
                    class="px-6 py-3 rounded-xl font-medium transition-all duration-300 hover:scale-105 shadow-md hover:shadow-lg
                        {{ $selectedCategory == $cat->id 
                            ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white ring-2 ring-blue-400' 
                            : 'bg-white dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700 hover:border-blue-400 dark:hover:border-blue-600' 
                        }}"
                >
                    <span class="flex items-center gap-2">
                        {{ $cat->name }}
                        @if($selectedCategory == $cat->id)
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        @endif
                    </span>
                </button>
                @endforeach
            </div>
        </div>

        <!-- FOOD GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse ($foods as $food)
            <div class="group bg-white dark:bg-zinc-900 rounded-2xl shadow-lg hover:shadow-2xl border border-zinc-200 dark:border-zinc-800 overflow-hidden transform transition-all duration-500 hover:-translate-y-2 animate-fadeIn">
                
                <!-- Image Container -->
                <div class="relative overflow-hidden bg-gradient-to-br from-zinc-100 to-zinc-200 dark:from-zinc-800 dark:to-zinc-900 aspect-square">
                    <img 
                        src="{{ asset('storage/' . $food->image) }}" 
                        loading="lazy"
                        alt="{{ $food->name }}"
                        class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-700"
                    />
                    
                    @if ($food->discount > 0)
                    <div class="absolute top-3 right-3 bg-gradient-to-r from-red-500 to-red-600 text-white px-3 py-1.5 rounded-full text-sm font-bold shadow-lg animate-pulse">
                        {{ $food->discount }}% OFF
                    </div>
                    @endif
                </div>

                <!-- Content -->
                <div class="p-5 space-y-3">
                    <div>
                        <h3 class="text-xl font-bold text-zinc-900 dark:text-white truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                            {{ $food->name }}
                        </h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 flex items-center gap-1 mt-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                            </svg>
                            {{ $food->category->name }}
                        </p>
                    </div>

                    <!-- Price -->
                    <div class="flex items-baseline gap-2">
                        @if ($food->discount > 0)
                        @php
                        $discounted = $food->price - ($food->price * ($food->discount / 100));
                        @endphp
                        <p class="text-2xl font-bold bg-gradient-to-r from-green-600 to-green-500 bg-clip-text text-transparent">
                            ₱{{ number_format($discounted, 2) }}
                        </p>
                        <p class="text-sm line-through text-zinc-400">
                            ₱{{ number_format($food->price, 2) }}
                        </p>
                        @else
                        <p class="text-2xl font-bold text-zinc-900 dark:text-white">
                            ₱{{ number_format($food->price, 2) }}
                        </p>
                        @endif
                    </div>

                    <!-- View Button -->
                    <button 
                        wire:click="showFood({{ $food->id }})"
                        class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white py-3 rounded-xl font-semibold transition-all duration-300 hover:scale-105 shadow-md hover:shadow-lg flex items-center justify-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        View Details
                    </button>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-zinc-100 dark:bg-zinc-800 mb-4">
                    <svg class="w-10 h-10 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-zinc-900 dark:text-white mb-2">No food items found</h3>
                <p class="text-zinc-500 dark:text-zinc-400 mb-6">Try adjusting your search or filters</p>
                @if($search || $selectedCategory)
                <button 
                    wire:click="clearFilters"
                    class="px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white rounded-xl font-medium transition-all duration-300 hover:scale-105"
                >
                    Clear Filters
                </button>
                @endif
            </div>
            @endforelse
        </div>

        <!-- PAGINATION -->
        @if($foods->hasPages())
        <div class="mt-8">
            {{ $foods->links() }}
        </div>
        @endif

    </div>

    <!-- MODAL for Food Details -->
    <flux:modal name="foodModal" size="xl" class="backdrop-blur-sm">
        @if($selectedFood)
        <div class="bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-0">

                <!-- Image Section -->
                <div class="relative bg-gradient-to-br from-zinc-100 to-zinc-200 dark:from-zinc-800 dark:to-zinc-900 flex items-center justify-center p-8">
                    <img 
                        src="{{ asset('storage/' . $selectedFood->image) }}"
                        alt="{{ $selectedFood->name }}"
                        class="w-full h-full max-h-96 object-contain rounded-xl shadow-2xl"
                    />
                    @if ($selectedFood->discount > 0)
                    <div class="absolute top-4 right-4 bg-gradient-to-r from-red-500 to-red-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                        {{ $selectedFood->discount }}% OFF
                    </div>
                    @endif
                </div>

                <!-- Details Section -->
                <div class="p-8 space-y-6 flex flex-col">
                    <!-- Header -->
                    <div>
                        <h2 class="text-3xl font-bold text-zinc-900 dark:text-white mb-2">
                            {{ $selectedFood->name }}
                        </h2>
                        <p class="inline-flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400 bg-zinc-100 dark:bg-zinc-800 px-3 py-1.5 rounded-full">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                            </svg>
                            {{ $selectedFood->category->name }}
                        </p>
                    </div>

                    <!-- Description -->
                    <div class="flex-1">
                        <p class="text-zinc-600 dark:text-zinc-300 leading-relaxed">
                            {{ $selectedFood->details }}
                        </p>
                    </div>

                    <!-- Price -->
                    <div class="bg-zinc-50 dark:bg-zinc-800 p-4 rounded-xl">
                        @if ($selectedFood->discount > 0)
                        @php
                        $discounted = $selectedFood->price - ($selectedFood->price * ($selectedFood->discount / 100));
                        @endphp
                        <div class="flex items-baseline gap-3">
                            <p class="text-4xl font-bold bg-gradient-to-r from-green-600 to-green-500 bg-clip-text text-transparent">
                                ₱{{ number_format($discounted, 2) }}
                            </p>
                            <p class="text-lg line-through text-zinc-400">
                                ₱{{ number_format($selectedFood->price, 2) }}
                            </p>
                        </div>
                        <p class="text-sm text-green-600 dark:text-green-400 font-semibold mt-1">
                            You save ₱{{ number_format($selectedFood->price - $discounted, 2) }}
                        </p>
                        @else
                        <p class="text-4xl font-bold text-zinc-900 dark:text-white">
                            ₱{{ number_format($selectedFood->price, 2) }}
                        </p>
                        @endif
                    </div>

                    <!-- Quantity Selector -->
                    <div class="bg-zinc-50 dark:bg-zinc-800 p-4 rounded-xl">
                        <label class="block text-sm font-semibold text-zinc-700 dark:text-zinc-300 mb-3">
                            Quantity
                        </label>
                        <div class="flex items-center gap-4">
                            <button 
                                wire:click="quantityMinus"
                                class="w-12 h-12 flex items-center justify-center bg-white dark:bg-zinc-700 border-2 border-zinc-300 dark:border-zinc-600 rounded-xl text-xl font-bold hover:bg-zinc-100 dark:hover:bg-zinc-600 transition-all duration-300 hover:scale-110"
                            >
                                −
                            </button>

                            <span class="text-3xl font-bold text-zinc-900 dark:text-white min-w-[60px] text-center">
                                {{ $quantity }}
                            </span>

                            <button 
                                wire:click="quantityPlus"
                                class="w-12 h-12 flex items-center justify-center bg-white dark:bg-zinc-700 border-2 border-zinc-300 dark:border-zinc-600 rounded-xl text-xl font-bold hover:bg-zinc-100 dark:hover:bg-zinc-600 transition-all duration-300 hover:scale-110"
                            >
                                +
                            </button>
                        </div>
                    </div>

                    <!-- Add to Cart Button -->
                    <button 
                        wire:click="addToCart"
                        class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white py-4 rounded-xl font-bold text-lg transition-all duration-300 hover:scale-105 shadow-lg hover:shadow-xl flex items-center justify-center gap-3"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>
        @endif
    </flux:modal>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.6s ease-out;
        }

        .scrollbar-thin::-webkit-scrollbar {
            height: 6px;
        }

        .scrollbar-thin::-webkit-scrollbar-track {
            background: transparent;
        }

        .scrollbar-thumb-zinc-300::-webkit-scrollbar-thumb {
            background-color: #d4d4d8;
            border-radius: 3px;
        }

        .dark .scrollbar-thumb-zinc-700::-webkit-scrollbar-thumb {
            background-color: #3f3f46;
            border-radius: 3px;
        }
    </style>
</div>