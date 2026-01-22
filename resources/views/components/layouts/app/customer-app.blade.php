<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:header sticky container class="bg-zinc-50 dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
        <flux:brand href="{{ route('home') }}" logo="https://scontent.fmnl4-4.fna.fbcdn.net/v/t39.30808-6/476262781_1446317459676706_5535071498363454168_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=86c6b0&_nc_eui2=AeFMP_7pslUtHPxBNpBlgZn9gQsyEduAwmWBCzIR24DCZeIXREqEiwc7b44mFiRa1PrsdayQkcEH3t49Pd9QrXTg&_nc_ohc=FTq7pmhSfokQ7kNvwE68A9C&_nc_oc=AdllIVbe6s3NK3dKvkHrZVKSJlQLU1Z9wSfX-dFnn2Eb6bo5la2N8No7YUM2O9ltMagKLuHmz377UkNlIq7UqWDJ&_nc_zt=23&_nc_ht=scontent.fmnl4-4.fna&_nc_gid=E_tXbhzGkk1qwyj7ms6kNQ&oh=00_AfnoEIXonjUVPnfh-5it31aV_4kPUvhsQcXjTtVte5hkww&oe=69599AEF" name="Yuumis Foodies"
            class="max-lg:hidden dark:hidden" />
        <flux:brand href="{{ route('home') }}" logo="https://scontent.fmnl4-4.fna.fbcdn.net/v/t39.30808-6/476262781_1446317459676706_5535071498363454168_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=86c6b0&_nc_eui2=AeFMP_7pslUtHPxBNpBlgZn9gQsyEduAwmWBCzIR24DCZeIXREqEiwc7b44mFiRa1PrsdayQkcEH3t49Pd9QrXTg&_nc_ohc=FTq7pmhSfokQ7kNvwE68A9C&_nc_oc=AdllIVbe6s3NK3dKvkHrZVKSJlQLU1Z9wSfX-dFnn2Eb6bo5la2N8No7YUM2O9ltMagKLuHmz377UkNlIq7UqWDJ&_nc_zt=23&_nc_ht=scontent.fmnl4-4.fna&_nc_gid=E_tXbhzGkk1qwyj7ms6kNQ&oh=00_AfnoEIXonjUVPnfh-5it31aV_4kPUvhsQcXjTtVte5hkww&oe=69599AEF" name="Yuumis Foodies"
            class="max-lg:!hidden hidden dark:flex" />
        <flux:navbar class="max-lg:hidden">
            <flux:navbar.item icon="home" href="{{ route('home') }}">Home</flux:navbar.item>
            <flux:navbar.item icon="queue-list" href="{{ route('menu') }}">Menu</flux:navbar.item>
            <flux:navbar.item icon="clipboard-document-list" href="{{ route('customer.order.history') }}">Order History
            </flux:navbar.item>
            <flux:navbar.item icon="shopping-cart" badge="12" href="{{ route('cart') }}">Cart</flux:navbar.item>
            <flux:navbar.item icon="information-circle" href="{{ route('about') }}">About us</flux:navbar.item>
            <flux:navbar.item icon="phone" href="{{ route('contact') }}">Contact us</flux:navbar.item>
        </flux:navbar>
        <flux:spacer />
        <flux:navbar class="me-4">
            @if(!Auth::check())
            <flux:navmenu.item href="{{ route('login') }}">Log in</flux:navmenu.item>
            <flux:navmenu.item href="{{ route('register') }}">Sign up</flux:navmenu.item>
            @endif
        </flux:navbar>
        @if(Auth::check())
        @php
        $customer = Auth::user()->customer;
        $image = $customer?->image;
        $firstName = $customer?->first_name ?? Auth::user()->name;
        $initial = strtoupper(substr($firstName, 0, 1));
        @endphp

        <flux:dropdown position="bottom" align="end">
            @if($image)
                <flux:profile avatar="{{ asset('storage/' . $image) }}" />
            @else
                <flux:profile :initials="auth()->user()->initials()" />
            @endif

            {{-- Dropdown Menu --}}
            <flux:menu class="w-64">
                <div class="px-4 py-3">
                    <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">
                        {{ $customer?->first_name }}
                    </p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 truncate">
                        {{ Auth::user()->email }}
                    </p>
                </div>

                <flux:menu.separator />

                <flux:menu.item icon="cog-6-tooth" href="{{ route('profile.edit') }}">
                    Settings
                </flux:menu.item>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                        class="w-full text-left">
                        Log out
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
        @endif

    </flux:header>
    <flux:sidebar sticky collapsible="mobile"
        class="lg:hidden bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.header>
            <flux:sidebar.brand href="{{ route('home') }}" logo="https://scontent.fmnl4-4.fna.fbcdn.net/v/t39.30808-6/476262781_1446317459676706_5535071498363454168_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=86c6b0&_nc_eui2=AeFMP_7pslUtHPxBNpBlgZn9gQsyEduAwmWBCzIR24DCZeIXREqEiwc7b44mFiRa1PrsdayQkcEH3t49Pd9QrXTg&_nc_ohc=FTq7pmhSfokQ7kNvwE68A9C&_nc_oc=AdllIVbe6s3NK3dKvkHrZVKSJlQLU1Z9wSfX-dFnn2Eb6bo5la2N8No7YUM2O9ltMagKLuHmz377UkNlIq7UqWDJ&_nc_zt=23&_nc_ht=scontent.fmnl4-4.fna&_nc_gid=E_tXbhzGkk1qwyj7ms6kNQ&oh=00_AfnoEIXonjUVPnfh-5it31aV_4kPUvhsQcXjTtVte5hkww&oe=69599AEF"
                logo:dark="https://scontent.fmnl4-4.fna.fbcdn.net/v/t39.30808-6/476262781_1446317459676706_5535071498363454168_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=86c6b0&_nc_eui2=AeFMP_7pslUtHPxBNpBlgZn9gQsyEduAwmWBCzIR24DCZeIXREqEiwc7b44mFiRa1PrsdayQkcEH3t49Pd9QrXTg&_nc_ohc=FTq7pmhSfokQ7kNvwE68A9C&_nc_oc=AdllIVbe6s3NK3dKvkHrZVKSJlQLU1Z9wSfX-dFnn2Eb6bo5la2N8No7YUM2O9ltMagKLuHmz377UkNlIq7UqWDJ&_nc_zt=23&_nc_ht=scontent.fmnl4-4.fna&_nc_gid=E_tXbhzGkk1qwyj7ms6kNQ&oh=00_AfnoEIXonjUVPnfh-5it31aV_4kPUvhsQcXjTtVte5hkww&oe=69599AEF" name="Yuumis Foodies" />
            <flux:sidebar.collapse
                class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
        </flux:sidebar.header>
        <flux:sidebar.nav>
            <flux:sidebar.item icon="home" href="{{ route('home') }}">Home</flux:sidebar.item>
            <flux:sidebar.item icon="queue-list" href="{{ route('menu') }}">Menu</flux:sidebar.item>
            <flux:sidebar.item icon="clipboard-document-list" href="{{ route('customer.order.history') }}">Order History
            </flux:sidebar.item>
            <flux:sidebar.item icon="shopping-cart" badge="12" href="{{ route('cart') }}">Cart</flux:sidebar.item>
            <flux:sidebar.item icon="information-circle" href="{{ route('about') }}">About</flux:sidebar.item>
            <flux:sidebar.item icon="phone" href="{{ route('contact') }}">Contact</flux:sidebar.item>
        </flux:sidebar.nav>
        <flux:sidebar.spacer />
        <flux:sidebar.nav>
            <flux:sidebar.item icon="cog-6-tooth" href="#">Settings</flux:sidebar.item>
            <flux:sidebar.item icon="information-circle" href="#">Help</flux:sidebar.item>
        </flux:sidebar.nav>
    </flux:sidebar>
    <flux:main container>
        {{ $slot }}
    </flux:main>

    @fluxScripts
</body>

</html>