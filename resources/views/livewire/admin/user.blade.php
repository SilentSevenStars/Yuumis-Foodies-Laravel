<div x-data
    @swal:success.window="Swal.fire({ icon:'success', title:$event.detail.message, timer:1500, showConfirmButton:false })"
    @swal:error.window="Swal.fire({ icon:'error', title:$event.detail.message, timer:1500, showConfirmButton:false })"
    @swal:confirm-delete.window="
        Swal.fire({
            title: 'Are you sure?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $wire.delete($event.detail.id);
            }
        });
    ">
    <div class="max-w-[85rem] px-4 py-10 mx-auto">
        <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
                <div class="p-1.5 min-w-full inline-block align-middle">
                    <div
                        class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow overflow-hidden">

                        <!-- HEADER -->
                        <div
                            class="px-6 py-4 grid gap-3 md:flex md:justify-between md:items-center border-b border-gray-200 dark:border-gray-700">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
                                    User Management
                                </h2>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Manage users, roles, and permissions
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <flux:modal.trigger name="create-user">
                                    <flux:button>Create User</flux:button>
                                </flux:modal.trigger>
                            </div>
                        </div>

                        <!-- FILTERS -->
                        <div
                            class="px-6 py-4 grid gap-3 md:flex md:items-center border-b border-gray-200 dark:border-gray-700">
                            <div class="flex-1">
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    placeholder="Search by name or email..."
                                    class="py-2 px-3 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div class="flex items-center gap-2">
                                <select wire:model.live="roleFilter"
                                    class="py-2 px-3 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">All Roles</option>
                                    @foreach ($allRoles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>

                                <select wire:model.live="perPage"
                                    class="py-2 px-3 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="5">5 per page</option>
                                    <option value="10">10 per page</option>
                                    <option value="25">25 per page</option>
                                    <option value="50">50 per page</option>
                                </select>
                            </div>
                        </div>

                        <!-- TABLE -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-start text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                            Image</th>
                                        <th
                                            class="px-6 py-3 text-start text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                            Name</th>
                                        <th
                                            class="px-6 py-3 text-start text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                            Email</th>
                                        <th
                                            class="px-6 py-3 text-start text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                            Contact</th>
                                        <th
                                            class="px-6 py-3 text-start text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                            Role</th>
                                        <th
                                            class="px-6 py-3 text-start text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                            Action</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse($users as $user)
                                    <tr
                                        class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="px-6 py-4">
                                            @if($user->employee)
                                            <img src="{{ $user->employee->image_url }}" alt="{{ $user->name }}"
                                                class="w-10 h-10 rounded-full object-cover">
                                            @else
                                            <div
                                                class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center">
                                                <span class="text-gray-500 dark:text-gray-300 font-semibold">
                                                    {{ substr($user->name, 0, 1) }}
                                                </span>
                                            </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $user->name }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $user->email
                                            }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                            {{ $user->employee?->formatted_contact_number ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($user->roles)
                                            @foreach ($user->roles as $role)
                                            <flux:badge variant="subtle" size="sm">{{ $role->name }}</flux:badge>
                                            @endforeach
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 flex gap-2">
                                            <flux:button variant="outline" size="sm"
                                                wire:click="openEdit({{ $user->id }})">
                                                Edit
                                            </flux:button>

                                            <flux:button variant="danger" size="sm"
                                                @click="$dispatch('swal:confirm-delete',{ id: {{ $user->id }} })">
                                                Delete
                                            </flux:button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-12 h-12 mb-2 text-gray-300 dark:text-gray-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                                    </path>
                                                </svg>
                                                <p class="text-sm">No users found</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CREATE USER MODAL -->
    <flux:modal name="create-user" class="md:w-[600px]">
        <div class="space-y-6">
            <!-- Header -->
            <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Create New User</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Add a new user to the system</p>
            </div>

            <!-- Image Upload with Drag & Drop -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Profile Picture</label>
                <div class="flex items-center justify-center w-full">
                    <label for="create-dropzone"
                        class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
                        x-data="{ isDragging: false }" @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="isDragging = false; $refs.fileInput.files = $event.dataTransfer.files; $refs.fileInput.dispatchEvent(new Event('change', { bubbles: true }))"
                        :class="{ 'border-blue-500 bg-blue-50 dark:bg-blue-900/20': isDragging }">

                        @if ($imagePreview)
                        <div class="relative">
                            <img src="{{ $imagePreview }}" class="h-40 w-40 object-cover rounded-lg">
                            <button type="button" wire:click="$set('image', null); $set('imagePreview', null)"
                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        @else
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                </path>
                            </svg>
                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                <span class="font-semibold">Click to upload</span> or drag and drop
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG or JPEG (MAX. 2MB)</p>
                        </div>
                        @endif

                        <input id="create-dropzone" x-ref="fileInput" type="file" wire:model="image" class="hidden"
                            accept="image/*">
                    </label>
                </div>
                @error('image') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Name Fields -->
            <div class="grid grid-cols-3 gap-4">
                <div class="col-span-3 sm:col-span-1">
                    <flux:input label="First Name" wire:model="first_name" placeholder="Juan" />
                    @error('first_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="col-span-3 sm:col-span-1">
                    <flux:input label="Middle Name (Optional)" wire:model="middle_name" placeholder="Cruz" />
                    @error('middle_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="col-span-3 sm:col-span-1">
                    <flux:input label="Last Name" wire:model="last_name" placeholder="Dela Cruz" />
                    @error('last_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Contact & Email -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <flux:input label="Email" type="email" wire:model="email" placeholder="juan@example.com" />
                    @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <flux:input label="Contact Number" wire:model="contact_number" placeholder="9XX XXX XXXX"
                        maxlength="13" />
                    @error('contact_number') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Address -->
            <div>
                <flux:input label="Address" wire:model="address" placeholder="123 Main St, Malolos, Bulacan" />
                @error('address') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Password Fields -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <flux:input label="Password" type="password" wire:model="password" />
                    @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <flux:input label="Confirm Password" type="password" wire:model="confirm_password" />
                    @error('confirm_password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Role Selection -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Role</label>
                <div class="space-y-2">
                    @foreach ($allRoles as $role)
                    <label
                        class="flex items-center p-3 border border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <input type="radio" wire:model="selectedRole" value="{{ $role->name }}" class="mr-3">
                        <div class="flex-1">
                            <span class="font-medium text-gray-800 dark:text-gray-200">{{ $role->name }}</span>
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('selectedRole') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                <flux:button variant="ghost" flux:modal.close>Cancel</flux:button>
                <flux:button variant="primary" wire:click="create">Create User</flux:button>
            </div>
        </div>
    </flux:modal>

    <!-- EDIT USER MODAL -->
    <flux:modal name="edit-user" class="md:w-[600px]">
        <div class="space-y-6">
            <!-- Header -->
            <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Edit User</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update user information</p>
            </div>

            <!-- Image Upload with Drag & Drop -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Profile Picture</label>
                <div class="flex items-center justify-center w-full">
                    <label for="edit-dropzone"
                        class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
                        x-data="{ isDragging: false }" @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="isDragging = false; $refs.fileInput.files = $event.dataTransfer.files; $refs.fileInput.dispatchEvent(new Event('change', { bubbles: true }))"
                        :class="{ 'border-blue-500 bg-blue-50 dark:bg-blue-900/20': isDragging }">

                        @if ($imagePreview)
                        <div class="relative">
                            <img src="{{ $imagePreview }}" class="h-40 w-40 object-cover rounded-lg">
                            <button type="button" wire:click="$set('image', null); $set('imagePreview', null)"
                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        @else
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                </path>
                            </svg>
                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                <span class="font-semibold">Click to upload</span> or drag and drop
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG or JPEG (MAX. 2MB)</p>
                        </div>
                        @endif

                        <input id="edit-dropzone" x-ref="fileInput" type="file" wire:model="image" class="hidden"
                            accept="image/*">
                    </label>
                </div>
                @error('image') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Name Fields -->
            <div class="grid grid-cols-3 gap-4">
                <div class="col-span-3 sm:col-span-1">
                    <flux:input label="First Name" wire:model="first_name" />
                    @error('first_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="col-span-3 sm:col-span-1">
                    <flux:input label="Middle Name (Optional)" wire:model="middle_name" />
                    @error('middle_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="col-span-3 sm:col-span-1">
                    <flux:input label="Last Name" wire:model="last_name" />
                    @error('last_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Contact & Email -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <flux:input label="Email" type="email" wire:model="email" />
                    @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <flux:input label="Contact Number" wire:model="contact_number" maxlength="13" />
                    @error('contact_number') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Address -->
            <div>
                <flux:input label="Address" wire:model="address" />
                @error('address') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Password Fields (Optional for Edit) -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <flux:input label="New Password (Leave blank to keep current)" type="password"
                        wire:model="password" />
                    @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <flux:input label="Confirm New Password" type="password" wire:model="confirm_password" />
                    @error('confirm_password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Role Selection -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Role</label>
                <div class="space-y-2">
                    @foreach ($allRoles as $role)
                    <label
                        class="flex items-center p-3 border border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <input type="radio" wire:model="selectedRole" value="{{ $role->name }}" class="mr-3">
                        <div class="flex-1">
                            <span class="font-medium text-gray-800 dark:text-gray-200">{{ $role->name }}</span>
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('selectedRole') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                <flux:button variant="ghost" flux:modal.close>Cancel</flux:button>
                <flux:button variant="primary" wire:click="update">Update User</flux:button>
            </div>
        </div>
    </flux:modal>
</div>