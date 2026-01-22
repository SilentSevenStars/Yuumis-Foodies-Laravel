@role('Super Admin|Admin|Employee')
<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main>{{ $slot }}</flux:main>
</x-layouts.app.sidebar>
@endrole

@role('Delivery Personnel')
<x-layouts.app.delivery-sidebar :title="$title ?? null">
    <flux:main>{{ $slot }}</flux:main>
</x-layouts.app.delivery-sidebar>
@endrole

@role('Customer')
<x-layouts.app.customer-app :title="$title ?? null">
    {{ $slot }}
</x-layouts.app.customer-app>
@endrole

@if(!Auth::check())
<x-layouts.app.customer-app :title="$title ?? null">
    {{ $slot }}
</x-layouts.app.customer-app>
@endif