<?php

use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\DeliveryPersonnelManager;
use App\Livewire\Admin\FoodManager;
use App\Livewire\Admin\OrderManagement;
use App\Livewire\Admin\Role;
use App\Livewire\Admin\User;
use App\Livewire\Admin\VehicleManager;
use App\Livewire\Customer\About;
use App\Livewire\Customer\Cart;
use App\Livewire\Customer\Contact;
use App\Livewire\Customer\Home;
use App\Livewire\Customer\Menu;
use App\Livewire\Customer\Order;
use App\Livewire\Customer\OrderHistory;
use App\Livewire\Delivery\Dashboard as DeliveryDashboard;
use App\Livewire\Delivery\OrderDelivery;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/menu', Menu::class)->name('menu');
Route::get('/', Home::class)->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/order', Order::class)->name('customer.order');
Route::get('/order/history', OrderHistory::class)->name('customer.order.history');
Route::get('/contact', Contact::class)->name('contact');
Route::get('/about', About::class)->name('about');


Route::middleware(['auth', 'role:Super Admin|Admin|Employee'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/category', CategoryManager::class)->name('category');
    Route::get('/food', FoodManager::class)->name('food');
    Route::get('/roles', Role::class)->name('role');
    Route::get('/users', User::class)->name('user');
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/delivery-personnel', DeliveryPersonnelManager::class)->name('delivery.personnel');
    Route::get('/vehicles', VehicleManager::class)->name('vehicle');
    Route::get('/orders', OrderManagement::class)->name('order');
});

Route::middleware(['auth', 'role:Customer'])->group(function () {
    Route::get('/cart', Cart::class)->name('cart');
    Route::get('/order', Order::class)->name('customer.order');
    Route::get('/order/history', OrderHistory::class)->name('customer.order.history');
});

Route::middleware(['auth', 'role:Delivery Personnel'])->prefix('delivery')->name('delivery.')->group(function () {
    Route::get('/dashboard', DeliveryDashboard::class)->name('dashboard');
});



Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
