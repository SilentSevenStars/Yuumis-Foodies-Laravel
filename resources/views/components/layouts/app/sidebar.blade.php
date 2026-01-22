<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

        <flux:sidebar.header>
            <flux:sidebar.brand href="route('admin.dashboard')"
                logo="https://scontent.fmnl4-4.fna.fbcdn.net/v/t39.30808-6/476262781_1446317459676706_5535071498363454168_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=86c6b0&_nc_eui2=AeFMP_7pslUtHPxBNpBlgZn9gQsyEduAwmWBCzIR24DCZeIXREqEiwc7b44mFiRa1PrsdayQkcEH3t49Pd9QrXTg&_nc_ohc=FTq7pmhSfokQ7kNvwE68A9C&_nc_oc=AdllIVbe6s3NK3dKvkHrZVKSJlQLU1Z9wSfX-dFnn2Eb6bo5la2N8No7YUM2O9ltMagKLuHmz377UkNlIq7UqWDJ&_nc_zt=23&_nc_ht=scontent.fmnl4-4.fna&_nc_gid=E_tXbhzGkk1qwyj7ms6kNQ&oh=00_AfnoEIXonjUVPnfh-5it31aV_4kPUvhsQcXjTtVte5hkww&oe=69599AEF"
                logo:dark="https://scontent.fmnl4-4.fna.fbcdn.net/v/t39.30808-6/476262781_1446317459676706_5535071498363454168_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=86c6b0&_nc_eui2=AeFMP_7pslUtHPxBNpBlgZn9gQsyEduAwmWBCzIR24DCZeIXREqEiwc7b44mFiRa1PrsdayQkcEH3t49Pd9QrXTg&_nc_ohc=FTq7pmhSfokQ7kNvwE68A9C&_nc_oc=AdllIVbe6s3NK3dKvkHrZVKSJlQLU1Z9wSfX-dFnn2Eb6bo5la2N8No7YUM2O9ltMagKLuHmz377UkNlIq7UqWDJ&_nc_zt=23&_nc_ht=scontent.fmnl4-4.fna&_nc_gid=E_tXbhzGkk1qwyj7ms6kNQ&oh=00_AfnoEIXonjUVPnfh-5it31aV_4kPUvhsQcXjTtVte5hkww&oe=69599AEF"
                name="Yuumis Foodies" />
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>



        <flux:navlist variant="outline">
            <flux:navlist.group :heading="__('Platform')" class="grid">
                <flux:navlist.item icon="home" :href="route('admin.dashboard')"
                    :current="request()->routeIs('admin.dashboard')" wire:navigate>{{ __('Dashboard') }}
                </flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('admin.category')"
                    :current="request()->routeIs('admin.category')" wire:navigate>{{ __('Category') }}
                </flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('admin.food')" :current="request()->routeIs('admin.food')"
                    wire:navigate>{{ __('Food') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('admin.role')" :current="request()->routeIs('admin.role')"
                    wire:navigate>{{ __('Role') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('admin.user')" :current="request()->routeIs('admin.user')"
                    wire:navigate>{{ __('User') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('admin.delivery.personnel')"
                    :current="request()->routeIs('admin.delivery.personnel')" wire:navigate>{{ __('Delivery Personnel')
                    }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('admin.vehicle')"
                    :current="request()->routeIs('admin.vehicle')" wire:navigate>{{ __('Vehicle') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('admin.order')" :current="request()->routeIs('admin.order')"
                    wire:navigate>{{ __('Orders') }}</flux:navlist.item>
            </flux:navlist.group>
        </flux:navlist>

        <flux:spacer />

        <!-- Desktop User Menu -->
        @php
        $employee = auth()->user()->employee;
        $image = $employee?->image;
        @endphp
        <flux:dropdown class="hidden lg:block" position="bottom" align="start">
            @if ($image)
            <flux:profile avatar="{{ asset('storage/' . $image) }}" :name="auth()->user()->name"
                icon:trailing="chevrons-up-down" />
            @else
            <flux:profile :name="auth()->user()->name" :initials="auth()->user()->initials()"
                icon:trailing="chevrons-up-down" />
            @endif

            <flux:menu class="w-[220px]">
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                            </span>

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:sidebar>

    <!-- Mobile User Menu -->
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            @if ($image)
            <flux:profile avatar="{{ asset('storage/' . $image) }}" :name="auth()->user()->name"
                icon-trailing="chevron-down" />
            @else
            <flux:profile :initials="auth()->user()->initials()" :name="auth()->user()->name"
                icon-trailing="chevron-down" />
            @endif

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                            </span>

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @fluxScripts
</body>

</html>