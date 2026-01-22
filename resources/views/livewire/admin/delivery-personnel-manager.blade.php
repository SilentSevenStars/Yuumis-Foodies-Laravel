<div x-data="{}" @swal:success.window="Swal.fire({ 
        icon: 'success', 
        title: 'Success!',
        text: $event.detail.message, 
        timer: 2000, 
        showConfirmButton: false,
        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
        color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#000'
    })" @swal:error.window="Swal.fire({ 
        icon: 'error', 
        title: 'Error!',
        text: $event.detail.message, 
        timer: 2500, 
        showConfirmButton: false,
        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
        color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#000'
    })" @swal:confirm-delete.window="
        Swal.fire({ 
            title: 'Are you sure?', 
            text: 'This will also delete their user account. You won\'t be able to revert this!', 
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
                $wire.delete($event.detail.id); 
            } 
        });
    ">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Delivery Personnel Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage your delivery team</p>
                </div>
                <flux:modal.trigger name="create-personnel">
                    <flux:button icon="plus" variant="primary">Add Personnel</flux:button>
                </flux:modal.trigger>
            </div>

            <!-- Filters Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex flex-col lg:flex-row gap-4">
                    <!-- Search Input -->
                    <div class="flex-1">
                        <flux:input wire:model.live.debounce.300ms="search" placeholder="Search by name or contact..."
                            icon="magnifying-glass" />
                    </div>

                    <!-- Status Filter -->
                    <div class="lg:w-48">
                        <flux:select wire:model.live="statusFilter" placeholder="All Statuses">
                            <option value="">All Statuses</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="archieve">Archived</option>
                        </flux:select>
                    </div>
                </div>
            </div>
            <!-- Personnel Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($personnels as $personnel)
                <div wire:key="personnel-{{ $personnel->id }}"
                    class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md dark:hover:shadow-gray-900 transition-shadow overflow-hidden">
                    <!-- Card Header with Image -->
                    <div class="relative h-48 bg-gradient-to-br from-blue-500 to-purple-600">
                        @if($personnel->image)
                        <img src="{{ Storage::url($personnel->image) }}" alt="{{ $personnel->full_name }}"
                            class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="h-24 w-24 text-white opacity-50" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                            </svg>
                        </div>
                        @endif

                        <!-- Status Badge -->
                        <div class="absolute top-4 right-4">
                            @if($personnel->availability_status === 'active')
                            <span
                                class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">Active</span>
                            @elseif($personnel->availability_status === 'inactive')
                            <span
                                class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200">Inactive</span>
                            @else
                            <span
                                class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200">Archived</span>
                            @endif
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">{{ $personnel->full_name }}
                        </h3>

                        <div class="space-y-2 mb-4">
                            <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                {{ $personnel->contact_number }}
                            </div>

                            <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ Str::limit($personnel->address, 25) }}
                            </div>

                            <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                {{ $personnel->vehicle ? $personnel->vehicle->type . ', ' . $personnel->vehicle->name :
                                'No vehicle' }}
                            </div>
                        </div>

                        <!-- Stats -->
                        <div
                            class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{
                                    $personnel->orders_count }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">Total Orders</div>
                            </div>
                            <div class="h-8 w-px bg-gray-200 dark:bg-gray-700"></div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{
                                    $personnel->completed_deliveries_count }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">Completed</div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2 mt-4">
                            <flux:modal.trigger name="view-personnel-{{ $personnel->id }}">
                                <flux:button icon="eye" variant="ghost" size="sm" class="flex-1">View</flux:button>
                            </flux:modal.trigger>
                            <flux:modal.trigger name="edit-personnel-{{ $personnel->id }}">
                                <flux:button wire:click="editPersonnel({{ $personnel->id }})" icon="pencil"
                                    variant="ghost" size="sm" class="flex-1">
                                    Edit
                                </flux:button>
                            </flux:modal.trigger>
                            <flux:button @click="$dispatch('swal:confirm-delete', { id: {{ $personnel->id }} })"
                                icon="trash" variant="danger" size="sm">
                            </flux:button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full">
                    <div
                        class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-12 text-center">
                        <svg class="h-16 w-16 text-gray-400 dark:text-gray-600 mx-auto mb-4" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400 text-lg font-medium">No delivery personnel found</p>
                        <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Get started by adding a new team member
                        </p>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($personnels->hasPages())
            <div class="mt-6">
                {{ $personnels->links() }}
            </div>
            @endif
        </div>
    </div>
    <!-- Create Personnel Modal -->
    <flux:modal name="create-personnel" class="md:max-w-3xl">
        <form wire:submit.prevent="create">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Add New Personnel</flux:heading>
                    <flux:subheading>Create a new delivery personnel</flux:subheading>
                </div>

                <!-- Personal Info -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <flux:input label="First Name *" placeholder="Enter first name" wire:model="first_name" />
                        @error('first_name')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                    <div>
                        <flux:input label="Middle Name" placeholder="Optional" wire:model="middle_name" />
                    </div>
                    <div>
                        <flux:input label="Last Name *" placeholder="Enter last name" wire:model="last_name" />
                        @error('last_name')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <!-- Email and Password Section -->
                <div
                    class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg space-y-4 border border-blue-200 dark:border-blue-800">
                    <div>
                        <flux:input label="Email *" type="email" placeholder="Enter email address" wire:model="email" />
                        @error('email')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <flux:input label="Password *" type="password" placeholder="Enter password"
                                wire:model="password" />
                            @error('password')
                            <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>
                        <div>
                            <flux:input label="Confirm Password *" type="password" placeholder="Confirm password"
                                wire:model="password_confirmation" />
                            @error('password_confirmation')
                            <flux:error>{{ $message }}</flux:error>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Contact and Vehicle -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:input label="Contact Number *" placeholder="09123456789" wire:model="contact_number" />
                        @error('contact_number')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                    <div>
                        <flux:select wire:model="vehicle_id" label="Vehicle *" placeholder="Select vehicle">
                            @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}">
                                {{ $vehicle->type }} - {{ $vehicle->name }} ({{ $vehicle->decrypted_registration_number }})
                            </option>
                            @endforeach
                        </flux:select>
                        @error('vehicle_id')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <flux:input label="Address *" placeholder="Enter complete address" wire:model="address" />
                    @error('address')
                    <flux:error>{{ $message }}</flux:error>
                    @enderror
                </div>

                <!-- Image and Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Image Upload -->
                    <div x-data="{ preview: null }">
                        <flux:field label="Profile Photo *">
                            <div x-show="!preview"
                                class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center hover:border-blue-400 dark:hover:border-blue-500 transition cursor-pointer"
                                @click="$refs.fileInput.click()">
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" stroke="currentColor"
                                    fill="none" viewBox="0 0 48 48">
                                    <path
                                        d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <p class="mt-2 text-sm font-medium text-gray-700 dark:text-gray-300">Upload a file</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">PNG, JPG up to 2MB</p>
                            </div>

                            <div x-show="preview" class="relative">
                                <img :src="preview"
                                    class="w-full h-48 object-cover rounded-lg border-2 border-gray-200 dark:border-gray-600">
                                <button type="button"
                                    @click="preview = null; $refs.fileInput.value = ''; $wire.set('image', null)"
                                    class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <input type="file" x-ref="fileInput" class="hidden" wire:model="image" accept="image/*"
                                @change="preview = URL.createObjectURL($event.target.files[0])" />

                            <div wire:loading wire:target="image" class="mt-2 text-sm text-blue-600 dark:text-blue-400">
                                Uploading...
                            </div>
                        </flux:field>
                        @error('image')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <flux:select wire:model="availability_status" label="Status *" placeholder="Select status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="archieve">Archived</option>
                        </flux:select>
                        @error('availability_status')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" icon="check">Create Personnel</flux:button>
                </div>
            </div>
        </form>
    </flux:modal>
    <!-- View & Edit Modals for each personnel -->
    @foreach($personnels as $personnel)
    <!-- View Modal -->
    <flux:modal name="view-personnel-{{ $personnel->id }}" class="md:max-w-2xl">
        <div class="space-y-6">
            <flux:heading size="lg">Personnel Details</flux:heading>

            <div class="flex items-center gap-6">
                @if($personnel->image)
                <img src="{{ Storage::url($personnel->image) }}" alt="{{ $personnel->full_name }}"
                    class="h-32 w-32 object-cover rounded-lg shadow-md border-2 border-gray-200 dark:border-gray-600">
                @else
                <div
                    class="h-32 w-32 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                    <svg class="h-16 w-16 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                    </svg>
                </div>
                @endif

                <div class="flex-1">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $personnel->full_name }}</h3>
                    <p class="text-gray-600 dark:text-gray-400">{{ $personnel->user->email }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Contact</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $personnel->contact_number }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $personnel->address }}</p>
                </div>
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-200 dark:border-blue-800">
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Vehicle</h4>
                    <p class="text-sm text-gray-900 dark:text-white font-semibold">{{ $personnel->vehicle->type }}, {{
                        $personnel->vehicle->name }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <div
                    class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 text-center">
                    <div class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $personnel->orders_count }}
                    </div>
                    <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Total Orders</div>
                </div>
                <div
                    class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 text-center">
                    <div class="text-3xl font-bold text-green-600 dark:text-green-400">{{
                        $personnel->completed_deliveries_count }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Completed</div>
                </div>
                <div
                    class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 text-center">
                    <div class="text-3xl font-bold text-purple-600 dark:text-purple-400">{{
                        $personnel->assigned_orders_count }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Assigned</div>
                </div>
            </div>
        </div>
    </flux:modal>

    <!-- Edit Modal -->
    <flux:modal name="edit-personnel-{{ $personnel->id }}" class="md:max-w-2xl">
        <form wire:submit.prevent="update">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Edit Personnel</flux:heading>
                    <flux:subheading>Update personnel information</flux:subheading>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <flux:input label="First Name *" wire:model="editFirstName" />
                        @error('editFirstName')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                    <div>
                        <flux:input label="Middle Name" wire:model="editMiddleName" />
                    </div>
                    <div>
                        <flux:input label="Last Name *" wire:model="editLastName" />
                        @error('editLastName')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:input label="Contact Number *" wire:model="editContactNumber" />
                        @error('editContactNumber')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                    <div>
                        <flux:select wire:model="editVehicleId" label="Vehicle *" placeholder="Select vehicle">
                            @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}">
                                {{ $vehicle->type }} - {{ $vehicle->name }} ({{ $vehicle->decrypted_registration_number }})
                            </option>
                            @endforeach
                        </flux:select>
                        @error('editVehicleId')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <div>
                    <flux:input label="Address *" wire:model="editAddress" />
                    @error('editAddress')
                    <flux:error>{{ $message }}</flux:error>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:field label="Profile Photo">
                            @if($editExistingImage)
                            <img src="{{ Storage::url($editExistingImage) }}" alt="Current"
                                class="h-20 w-20 object-cover rounded-lg mb-2 border-2 border-gray-200 dark:border-gray-600">
                            @endif
                            <input type="file" wire:model="editImage"
                                class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 dark:file:bg-blue-900 file:text-blue-700 dark:file:text-blue-200 hover:file:bg-blue-100 dark:hover:file:bg-blue-800" />
                        </flux:field>
                        @error('editImage')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                    <div>
                        <flux:select wire:model="editAvailabilityStatus" label="Status *" placeholder="Select status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="archieve">Archived</option>
                        </flux:select>
                        @error('editAvailabilityStatus')
                        <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" icon="check">Update Personnel</flux:button>
                </div>
            </div>
        </form>
    </flux:modal>
    @endforeach
</div>