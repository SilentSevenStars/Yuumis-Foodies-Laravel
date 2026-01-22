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
            text: 'This role will be permanently deleted!', 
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
                $wire.deleteRole($event.detail.id); 
            } 
        });
    ">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Role Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage system roles and permissions</p>
                </div>
                <flux:modal.trigger name="create-role">
                    <flux:button icon="plus" variant="primary">Create Role</flux:button>
                </flux:modal.trigger>
            </div>

            <!-- Filters Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex flex-col sm:flex-row gap-4">
                    <!-- Search Input -->
                    <div class="flex-1">
                        <flux:input 
                            wire:model.live.debounce.300ms="search" 
                            placeholder="Search roles by name..." 
                            icon="magnifying-glass"
                        />
                    </div>
                    
                    <!-- Per Page Selector -->
                    <div class="sm:w-32">
                        <flux:select wire:model.live="perPage">
                            <option value="5">5 per page</option>
                            <option value="10">10 per page</option>
                            <option value="25">25 per page</option>
                            <option value="50">50 per page</option>
                        </flux:select>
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
                                    Role Name
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Guard
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Created
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($roles as $role)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 bg-indigo-100 dark:bg-indigo-900 rounded-full flex items-center justify-center">
                                                <svg class="h-4 w-4 text-indigo-600 dark:text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $role->name }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                                            {{ $role->guard_name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $role->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <flux:button 
                                                size="sm" 
                                                variant="ghost" 
                                                icon="pencil"
                                                wire:click="openEdit({{ $role->id }})"
                                            >
                                                Edit
                                            </flux:button>
                                            <flux:button 
                                                size="sm" 
                                                variant="danger" 
                                                icon="trash"
                                                @click="$dispatch('swal:confirm-delete', { id: {{ $role->id }} })"
                                            >
                                                Delete
                                            </flux:button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                            </svg>
                                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No roles found</h3>
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                @if($search)
                                                    Try adjusting your search criteria
                                                @else
                                                    Get started by creating a new role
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
                @if($roles->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        {{ $roles->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Create Role Modal -->
    <flux:modal name="create-role" class="md:w-96">
        <form wire:submit.prevent="create">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Create New Role</flux:heading>
                    <flux:subheading>Add a new role to the system</flux:subheading>
                </div>

                <flux:input 
                    label="Role Name" 
                    placeholder="Enter role name (e.g., Manager, Supervisor)" 
                    wire:model="name"
                    required
                />

                @error('name')
                    <flux:error>{{ $message }}</flux:error>
                @enderror

                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" icon="check">Create Role</flux:button>
                </div>
            </div>
        </form>
    </flux:modal>

    <!-- Edit Role Modal -->
    <flux:modal name="edit-role" class="md:w-96">
        <form wire:submit.prevent="update">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Edit Role</flux:heading>
                    <flux:subheading>Update role information</flux:subheading>
                </div>

                <flux:input 
                    label="Role Name" 
                    placeholder="Enter role name" 
                    wire:model="name"
                    required
                />

                @error('name')
                    <flux:error>{{ $message }}</flux:error>
                @enderror

                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" icon="check">Update Role</flux:button>
                </div>
            </div>
        </form>
    </flux:modal>
</div>