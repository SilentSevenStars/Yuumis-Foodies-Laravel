<?php

namespace App\Livewire\Customer;

use App\Models\CartList;
use App\Models\Order as OrderModel;
use App\Models\OrderItem;
use App\Models\OrderItems;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Order extends Component
{
    public $items = [];
    public $selectedItems = [];
    
    // Order form fields
    public $delivery_address = '';
    public $payment_method = 'cash';
    public $delivery_date = '';
    
    public $total_amount = 0;

    protected $rules = [
        'delivery_address' => 'required|string|max:255',
        'payment_method' => 'required|string',
        'delivery_date' => 'required|date|after_or_equal:today',
    ];

    public function mount()
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Customer')) {
            return redirect()->route('login');
        }

        $customer = $user->customer;
        if (!$customer || !$customer->cart) {
            return redirect()->route('cart');
        }

        // Pre-fill delivery address from customer profile
        $this->delivery_address = $customer->address;
        
        // Set minimum delivery date to tomorrow
        $this->delivery_date = now()->addDay()->format('Y-m-d');

        // Get selected items from session
        $selectedItemIds = session('checkout_items', []);
        
        if (empty($selectedItemIds)) {
            session()->flash('error', 'No items selected for checkout.');
            return redirect()->route('cart');
        }

        $this->items = CartList::with('food')
            ->whereIn('id', $selectedItemIds)
            ->where('cart_id', $customer->cart->id)
            ->get()
            ->toArray();
        
        $this->selectedItems = $selectedItemIds;

        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $total = 0;

        foreach ($this->items as $item) {
            $price = $item['food']['discount']
                ? $item['food']['price'] - ($item['food']['price'] * ($item['food']['discount'] / 100))
                : $item['food']['price'];

            $total += $price * $item['quantity'];
        }

        $this->total_amount = $total;
    }

    public function placeOrder()
    {
        $this->validate();

        if (empty($this->items)) {
            $this->dispatch('swal:error', message: 'No items to order.');
            return;
        }

        try {
            DB::beginTransaction();

            $user = Auth::user();
            $customer = $user->customer;

            // Create order with order_status as 'pending' (default in database)
            $order = OrderModel::create([
                'customer_id' => $customer->id,
                'total_amount' => $this->total_amount,
                'delivery_address' => $this->delivery_address,
                'payment_method' => $this->payment_method,
                'payment_status' => 'pending',
                'delivery_date' => $this->delivery_date,
                'order_status' => 'pending', // Changed from 'accept' to 'pending'
                'delivery_personnel_id' => null,
            ]);

            foreach ($this->items as $item) {
                OrderItems::create([
                    'order_id' => $order->id,
                    'food_id' => $item['food']['id'],
                    'quantity' => $item['quantity'],
                ]);

                // Remove from cart
                CartList::find($item['id'])->delete();
            }

            session()->forget('checkout_items');

            DB::commit();

            $this->dispatch('swal:success', message: 'Order placed successfully!');
            
            // Redirect to order history after 2 seconds
            return redirect()->route('customer.order.history')->with('success', 'Your order has been placed!');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('swal:error', message: 'Failed to place order. Please try again.');
        }
    }

    public function render()
    {
        return view('livewire.customer.order');
    }
}