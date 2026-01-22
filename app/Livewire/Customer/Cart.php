<?php

namespace App\Livewire\Customer;

use App\Models\CartList;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Cart extends Component
{
    public $items = [];
    public $checkedItems = [];

    public function mount()
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Customer')) {
            return redirect()->route('login');
        }

        $customer = $user->customer;
        if (!$customer || !$customer->cart) {
            $this->items = [];
            return;
        }

        $this->items = CartList::with('food')
            ->where('cart_id', $customer->cart->id)
            ->get()
            ->toArray();
    }

    public function updateQuantity($id, $type)
    {
        $item = CartList::find($id);

        if (!$item) return;

        if ($type === 'plus') {
            $item->increment('quantity');
        } else {
            if ($item->quantity > 1) {
                $item->decrement('quantity');
            }
        }

        $this->mount(); 
    }

    public function deleteItem($id)
    {
        $item = CartList::find($id);

        if (!$item) {
            $this->dispatch('swal:error', message: 'Item not found.');
            return;
        }

        $item->delete();
        
        // Remove from checked items if it was checked
        unset($this->checkedItems[$id]);
        
        $this->mount();

        $this->dispatch('swal:success', message: 'Food removed from cart!');
    }

    public function proceedToCheckout()
    {
        $selectedIds = array_keys(array_filter($this->checkedItems));
        
        if (empty($selectedIds)) {
            $this->dispatch('swal:error', message: 'Please select items to checkout.');
            return;
        }

        // Store selected items in session
        session(['checkout_items' => $selectedIds]);
        
        return redirect()->route('customer.order');
    }

    public function render()
    {
        $total = 0;

        foreach ($this->checkedItems as $id => $checked) {
            if ($checked) {
                $cartItem = CartList::with('food')->find($id);

                if ($cartItem) {
                    $price = $cartItem->food->discount
                        ? $cartItem->food->price - ($cartItem->food->price * ($cartItem->food->discount / 100))
                        : $cartItem->food->price;

                    $total += $price * $cartItem->quantity;
                }
            }
        }

        return view('livewire.customer.cart', [
            'totalPrice' => $total,
        ]);
    }
}