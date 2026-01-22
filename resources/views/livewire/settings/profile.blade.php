<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Profile')" :subheading="__('Update your profile information and photo')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            
            {{-- Profile Image Upload --}}
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                    Profile Photo
                </label>
                
                <div class="flex items-start gap-6">
                    {{-- Current/Preview Image --}}
                    <div class="flex-shrink-0">
                        @if ($image)
                            {{-- Preview new upload --}}
                            <div class="relative">
                                <img src="{{ $image->temporaryUrl() }}" 
                                     alt="Preview" 
                                     class="w-24 h-24 rounded-full object-cover border-4 border-gray-200 dark:border-gray-700">
                                <button 
                                    type="button"
                                    wire:click="removeImage"
                                    class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full p-1.5 shadow-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        @elseif ($existing_image)
                            {{-- Show existing image --}}
                            <img src="{{ Storage::url($existing_image) }}" 
                                 alt="{{ $first_name }}" 
                                 class="w-24 h-24 rounded-full object-cover border-4 border-gray-200 dark:border-gray-700">
                        @else
                            {{-- Show initials --}}
                            <div class="w-24 h-24 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center border-4 border-gray-200 dark:border-gray-700">
                                <span class="text-3xl font-bold text-white">
                                    {{ strtoupper(substr($first_name ?: $name, 0, 1)) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Drag & Drop Upload Area --}}
                    <div class="flex-1">
                        <div 
                            x-data="{ 
                                isDragging: false,
                                handleDrop(e) {
                                    this.isDragging = false;
                                    const file = e.dataTransfer.files[0];
                                    if (file && file.type.startsWith('image/')) {
                                        @this.upload('image', file);
                                    }
                                }
                            }"
                            @dragover.prevent="isDragging = true"
                            @dragleave.prevent="isDragging = false"
                            @drop.prevent="handleDrop($event)"
                            :class="{ 'border-blue-500 bg-blue-50 dark:bg-blue-900/20': isDragging }"
                            class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-6 text-center transition-all hover:border-gray-400 dark:hover:border-gray-500"
                        >
                            <div class="space-y-2">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                
                                <div class="text-sm text-gray-600 dark:text-gray-400">
                                    <label for="image-upload" class="relative cursor-pointer rounded-md font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-500">
                                        <span>Upload a file</span>
                                        <input 
                                            id="image-upload" 
                                            wire:model="image" 
                                            type="file" 
                                            accept="image/*"
                                            class="sr-only"
                                        >
                                    </label>
                                    <span>or drag and drop</span>
                                </div>
                                
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    PNG, JPG, GIF up to 2MB
                                </p>

                                @error('image')
                                    <p class="text-xs text-red-600 dark:text-red-400 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Loading Indicator --}}
                            <div wire:loading wire:target="image" class="mt-4">
                                <div class="flex items-center justify-center gap-2 text-blue-600 dark:text-blue-400">
                                    <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-sm font-medium">Uploading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Basic Account Information --}}
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Account Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <flux:input wire:model="name" :label="__('Full Name')" type="text" required autofocus autocomplete="name" />
                    <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />
                </div>

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                    <div class="mt-4">
                        <flux:text class="text-sm">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="cursor-pointer font-medium" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium text-green-600 dark:text-green-400 text-sm">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Personal Information --}}
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Personal Information</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <flux:input wire:model="first_name" :label="__('First Name')" type="text" required />
                        <flux:input wire:model="middle_name" :label="__('Middle Name')" type="text" />
                        <flux:input wire:model="last_name" :label="__('Last Name')" type="text" required />
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <flux:input wire:model="contact_number" :label="__('Contact Number')" type="text" required maxlength="11" />
                        <flux:input wire:model="address" :label="__('Address')" type="text" required />
                    </div>
                </div>
            </div>

            {{-- Save Button --}}
            <div class="flex items-center gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                <flux:button variant="primary" type="submit" class="min-w-[120px]">
                    <span wire:loading.remove wire:target="updateProfileInformation">{{ __('Save Changes') }}</span>
                    <span wire:loading wire:target="updateProfileInformation" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        {{ __('Saving...') }}
                    </span>
                </flux:button>

                <x-action-message on="profile-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>