<div x-data="{}" 
    @swal:success.window="Swal.fire({ 
        icon: 'success', 
        title: 'Success!',
        text: $event.detail.message, 
        timer: 2000, 
        showConfirmButton: false,
        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
        color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#000'
    })"
    @swal:error.window="Swal.fire({ 
        icon: 'error', 
        title: 'Error!',
        text: $event.detail.message, 
        timer: 2500, 
        showConfirmButton: false,
        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
        color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#000'
    })"
    @swal:confirm-delete.window="
        Swal.fire({ 
            title: 'Are you sure?', 
            text: 'This food item will be permanently deleted!', 
            icon: 'warning', 
            showCancelButton: true, 
            confirmButtonColor: '#ef4444', 
            cancelButtonColor: '#6b7280', 
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
            color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#000'
        }).then((result) => { 
            if (result.isConfirmed) { 
                $wire.deleteFood($event.detail.id); 
            } 
        });
    ">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Food Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage your food menu items</p>
                </div>
                <flux:modal.trigger name="create-modal">
                    <flux:button icon="plus" variant="primary">Add Food Item</flux:button>
                </flux:modal.trigger>
            </div>

            <!-- Filters Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex flex-col lg:flex-row gap-4">
                    <!-- Search Input -->
                    <div class="flex-1">
                        <flux:input 
                            wire:model.live.debounce.300ms="search" 
                            placeholder="Search by name or details..." 
                            icon="magnifying-glass"
                        />
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="lg:w-56">
                        <flux:select wire:model.live="filterCategory" placeholder="All Categories">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </flux:select>
                    </div>

                    <!-- Per Page Selector -->
                    <div class="lg:w-40">
                        <flux:select wire:model.live="perPage">
                            <option value="5">5 per page</option>
                            <option value="10">10 per page</option>
                            <option value="25">25 per page</option>
                            <option value="50">50 per page</option>
                        </flux:select>
                    </div>

                    <!-- Reset Button -->
                    @if($search || $filterCategory)
                        <flux:button 
                            wire:click="resetFilters" 
                            variant="ghost"
                            icon="x-mark"
                        >
                            Reset
                        </flux:button>
                    @endif
                </div>
            </div>

            <!-- Table Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Food Item
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Category
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Price
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Discount
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($foods as $food)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                                    <!-- Food Item with Image -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-16 w-16">
                                                <img 
                                                    src="{{ asset('storage/' . $food->image) }}" 
                                                    alt="{{ $food->name }}"
                                                    class="h-16 w-16 rounded-lg object-contain border-2 border-gray-200 dark:border-gray-600"
                                                    loading="lazy"
                                                >
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $food->name }}
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400 line-clamp-1">
                                                    {{ Str::limit($food->details, 50) }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Category -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200">
                                            {{ $food->category->name ?? 'No Category' }}
                                        </span>
                                    </td>

                                    <!-- Price -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm">
                                            @if($food->hasDiscount())
                                                <div class="flex flex-col">
                                                    <span class="font-semibold text-green-600 dark:text-green-400">
                                                        {{ $food->formatted_final_price }}
                                                    </span>
                                                    <span class="text-xs text-gray-400 dark:text-gray-500 line-through">
                                                        {{ $food->formatted_price }}
                                                    </span>
                                                </div>
                                            @else
                                                <span class="font-semibold text-gray-900 dark:text-white">
                                                    {{ $food->formatted_price }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Discount -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($food->hasDiscount())
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200">
                                                -{{ $food->discount }}%
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-400 dark:text-gray-500">No discount</span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <flux:button 
                                                size="sm" 
                                                variant="ghost" 
                                                icon="pencil"
                                                wire:click="edit({{ $food->id }})"
                                            >
                                                Edit
                                            </flux:button>
                                            <flux:button 
                                                size="sm" 
                                                variant="danger" 
                                                icon="trash"
                                                @click="$dispatch('swal:confirm-delete', { id: {{ $food->id }} })"
                                            >
                                                Delete
                                            </flux:button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No food items found</h3>
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                @if($search || $filterCategory)
                                                    Try adjusting your filters
                                                @else
                                                    Get started by adding your first food item
                                                @endif
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($foods->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        {{ $foods->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Create Food Modal -->
    <flux:modal name="create-modal" class="md:max-w-2xl">
        <form wire:submit.prevent="store">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Add New Food Item</flux:heading>
                    <flux:subheading>Fill in the details for the new food item</flux:subheading>
                </div>

                <!-- Image Upload with Drag & Drop -->
                <div x-data="{ 
                    isDragging: false,
                    handleDrop(e) {
                        this.isDragging = false;
                        const files = e.dataTransfer.files;
                        if (files.length > 0) {
                            $refs.fileInput.files = files;
                            $refs.fileInput.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    }
                }">
                    <flux:field label="Food Image *">
                        <div 
                            x-on:dragover.prevent="isDragging = true"
                            x-on:dragleave.prevent="isDragging = false"
                            x-on:drop.prevent="handleDrop($event)"
                            x-on:click="$refs.fileInput.click()"
                            :class="{ 'border-blue-500 bg-blue-50 dark:bg-blue-900/20': isDragging }"
                            class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-8 text-center cursor-pointer hover:border-gray-400 dark:hover:border-gray-500 transition-colors"
                        >
                            @if($previewImage)
                                <img src="{{ $previewImage }}" class="mx-auto h-40 w-40 object-cover rounded-lg mb-4 border-2 border-gray-200 dark:border-gray-600">
                            @else
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            @endif
                            
                            <p class="mt-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ $previewImage ? 'Click or drag to change image' : 'Click to upload or drag and drop' }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">PNG, JPG, WEBP up to 2MB</p>
                            
                            <input 
                                type="file" 
                                x-ref="fileInput" 
                                class="hidden" 
                                wire:model="image" 
                                accept="image/jpeg,image/jpg,image/png,image/webp"
                            >
                        </div>
                        @error('image')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </flux:field>
                </div>

                <!-- Name and Category Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:input 
                            label="Food Name *" 
                            placeholder="Enter food name" 
                            wire:model="name"
                        />
                        @error('name')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    <div>
                        <flux:select wire:model="category_id" label="Category *" placeholder="Select category">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </flux:select>
                        @error('category_id')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <!-- Details -->
                <div>
                    <flux:textarea 
                        label="Details *" 
                        placeholder="Describe the food item, ingredients, etc." 
                        wire:model="details"
                        rows="4"
                    />
                    @error('details')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </div>

                <!-- Price and Discount Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:input 
                            type="number" 
                            step="0.01"
                            label="Price (₱) *" 
                            placeholder="0.00" 
                            wire:model="price"
                        />
                        @error('price')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    <div>
                        <flux:input 
                            type="number" 
                            label="Discount (%)" 
                            placeholder="0" 
                            wire:model="discount"
                            min="0"
                            max="100"
                        />
                        @error('discount')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" icon="check">Create Food Item</flux:button>
                </div>
            </div>
        </form>
    </flux:modal>

    <!-- Edit Food Modal -->
    <flux:modal name="edit-modal" class="md:max-w-2xl">
        <form wire:submit.prevent="update">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Edit Food Item</flux:heading>
                    <flux:subheading>Update the food item details</flux:subheading>
                </div>

                <!-- Image Upload with Drag & Drop -->
                <div x-data="{ 
                    isDragging: false,
                    handleDrop(e) {
                        this.isDragging = false;
                        const files = e.dataTransfer.files;
                        if (files.length > 0) {
                            $refs.fileInput.files = files;
                            $refs.fileInput.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    }
                }">
                    <flux:field label="Food Image">
                        <div 
                            x-on:dragover.prevent="isDragging = true"
                            x-on:dragleave.prevent="isDragging = false"
                            x-on:drop.prevent="handleDrop($event)"
                            x-on:click="$refs.fileInput.click()"
                            :class="{ 'border-blue-500 bg-blue-50 dark:bg-blue-900/20': isDragging }"
                            class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-8 text-center cursor-pointer hover:border-gray-400 dark:hover:border-gray-500 transition-colors"
                        >
                            @if($previewImage)
                                <img src="{{ $previewImage }}" class="mx-auto h-40 w-40 object-cover rounded-lg mb-4 border-2 border-gray-200 dark:border-gray-600">
                            @else
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            @endif
                            
                            <p class="mt-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ $previewImage ? 'Click or drag to change image' : 'Click to upload or drag and drop' }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">PNG, JPG, WEBP up to 2MB</p>
                            
                            <input 
                                type="file" 
                                x-ref="fileInput" 
                                class="hidden" 
                                wire:model="image" 
                                accept="image/jpeg,image/jpg,image/png,image/webp"
                            >
                        </div>
                        @error('image')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </flux:field>
                </div>

                <!-- Name and Category Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:input 
                            label="Food Name *" 
                            placeholder="Enter food name" 
                            wire:model="name"
                        />
                        @error('name')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    <div>
                        <flux:select wire:model="category_id" label="Category *" placeholder="Select category">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </flux:select>
                        @error('category_id')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <!-- Details -->
                <div>
                    <flux:textarea 
                        label="Details *" 
                        placeholder="Describe the food item, ingredients, etc." 
                        wire:model="details"
                        rows="4"
                    />
                    @error('details')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </div>

                <!-- Price and Discount Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:input 
                            type="number" 
                            step="0.01"
                            label="Price (₱) *" 
                            placeholder="0.00" 
                            wire:model="price"
                        />
                        @error('price')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    <div>
                        <flux:input 
                            type="number" 
                            label="Discount (%)" 
                            placeholder="0" 
                            wire:model="discount"
                            min="0"
                            max="100"
                        />
                        @error('discount')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" icon="check">Update Food Item</flux:button>
                </div>
            </div>
        </form>
    </flux:modal>
</div>