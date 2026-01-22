<x-layouts.auth>
    <div class="flex flex-col gap-6">
        <x-auth-header 
            :title="__('Create an account')" 
            :description="__('Enter your details below to create your account')" 
        />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- First Name -->
            <flux:input
                name="first_name"
                :label="__('First Name')"
                :value="old('first_name')"
                type="text"
                required
                autofocus
                placeholder="Joseph"
            />

            <!-- Middle Name -->
            <flux:input
                name="middle_name"
                :label="__('Middle Name (Optional)')"
                :value="old('middle_name')"
                type="text"
                placeholder="Matthew"
            />

            <!-- Last Name -->
            <flux:input
                name="last_name"
                :label="__('Last Name')"
                :value="old('last_name')"
                type="text"
                required
                placeholder="Ringor"
            />

            <!-- Address -->
            <flux:input
                name="address"
                :label="__('Address')"
                :value="old('address')"
                type="text"
                required
                placeholder="Purok 5, Brgy. Sample"
            />

            <!-- Contact Number -->
            <flux:input
                name="contact_number"
                :label="__('Contact Number')"
                :value="old('contact_number')"
                type="text"
                required
                maxlength="11"
                placeholder="09123456789"
            />

            <!-- Email -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                placeholder="email@example.com"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Confirm Password')"
                type="password"
                required
                viewable
            />

            <flux:button type="submit" variant="primary" class="w-full">
                {{ __('Create account') }}
            </flux:button>
        </form>

        <div class="text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
        </div>
    </div>
</x-layouts.auth>
