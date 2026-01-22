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
            text: 'This vehicle will be permanently deleted!', 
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
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Vehicle Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage your delivery vehicles</p>
                </div>
                <flux:modal.trigger name="create-vehicle">
                    <flux:button icon="plus" variant="primary">Add Vehicle</flux:button>
                </flux:modal.trigger>
            </div>

            <!-- Filters Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex flex-col lg:flex-row gap-4">
                    <!-- Search Input -->
                    <div class="flex-1">
                        <flux:input 
                            wire:model.live.debounce.300ms="search" 
                            placeholder="Search by type, name or registration number..." 
                            icon="magnifying-glass"
                        />
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Type
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Name
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Assigned Personnel
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Created Date
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($vehicles as $vehicle)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                                    <!-- Type with Icon -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-blue-100 dark:bg-blue-900/50 rounded-full flex items-center justify-center">
                                                <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $vehicle->type }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Name -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $vehicle->name }}</span>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($vehicle->availability_status === 'active')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                                                Active
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Assigned Personnel -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ $vehicle->delivery_personnels_count }}
                                            {{ Str::plural('personnel', $vehicle->delivery_personnels_count) }}
                                        </span>
                                    </td>

                                    <!-- Created Date -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $vehicle->created_at->format('M d, Y') }}</span>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <flux:button 
                                                size="sm" 
                                                variant="ghost" 
                                                icon="pencil"
                                                wire:click="editVehicle({{ $vehicle->id }})"
                                            >
                                                Edit
                                            </flux:button>
                                            <flux:button 
                                                size="sm" 
                                                variant="danger" 
                                                icon="trash"
                                                @click="$dispatch('swal:confirm-delete', { id: {{ $vehicle->id }} })"
                                            >
                                                Delete
                                            </flux:button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                                </path>
                                            </svg>
                                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No vehicles found</h3>
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                Get started by adding your first vehicle
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($vehicles->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        {{ $vehicles->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Create Vehicle Modal -->
    <flux:modal name="create-vehicle" class="md:max-w-2xl">
        <form wire:submit.prevent="create">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Add New Vehicle</flux:heading>
                    <flux:subheading>Fill in the details for the new vehicle</flux:subheading>
                </div>

                <!-- Type and Name Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:input 
                            label="Vehicle Type *" 
                            placeholder="e.g., Motorcycle, Van, Truck" 
                            wire:model="type"
                        />
                        @error('type')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    <div>
                        <flux:input 
                            label="Vehicle Name *" 
                            placeholder="e.g., Red Motorcycle, Blue Van" 
                            wire:model="name"
                        />
                        @error('name')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <!-- Registration Number -->
                <div>
                    <flux:input 
                        label="Registration Number *" 
                        placeholder="e.g., ABC-1234" 
                        wire:model="registration_number"
                    />
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Will be encrypted for security</p>
                    @error('registration_number')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </div>

                <!-- Availability Status -->
                <div>
                    <flux:select wire:model="availability_status" label="Availability Status *" placeholder="Select status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </flux:select>
                    @error('availability_status')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" icon="check">Create Vehicle</flux:button>
                </div>
            </div>
        </form>
    </flux:modal>

    <!-- Edit Vehicle Modal -->
    <flux:modal name="edit-vehicle" class="md:max-w-2xl">
        <form wire:submit.prevent="update">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Edit Vehicle</flux:heading>
                    <flux:subheading>Update the vehicle information</flux:subheading>
                </div>

                <!-- Type and Name Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:input 
                            label="Vehicle Type *" 
                            placeholder="e.g., Motorcycle, Van, Truck" 
                            wire:model="editType"
                        />
                        @error('editType')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>

                    <div>
                        <flux:input 
                            label="Vehicle Name *" 
                            placeholder="e.g., Red Motorcycle, Blue Van" 
                            wire:model="editName"
                        />
                        @error('editName')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>

                <!-- Registration Number -->
                <div>
                    <flux:input 
                        label="Registration Number" 
                        placeholder="Leave empty to keep current" 
                        wire:model="editRegistrationNumber"
                    />
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Leave empty to keep existing registration. New value will be encrypted.</p>
                    @error('editRegistrationNumber')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </div>

                <!-- Availability Status -->
                <div>
                    <flux:select wire:model="editAvailabilityStatus" label="Availability Status *" placeholder="Select status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </flux:select>
                    @error('editAvailabilityStatus')
                        <flux:error>{{ $message }}</flux:error>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" icon="check">Update Vehicle</flux:button>
                </div>
            </div>
        </form>
    </flux:modal>
</div>
