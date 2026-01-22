<?php

namespace App\Livewire\Customer;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class OrderHistory extends Component
{
    use WithPagination;

    public $selectedOrder = null;
    public $search = '';
    public $statusFilter = 'all';
    public $viewType = 'order_status'; // 'order_status' or 'delivery_status'
    
    // Status counts
    public $orderStatusCounts = [];
    public $deliveryStatusCounts = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => 'all'],
        'viewType' => ['except' => 'order_status'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatedViewType()
    {
        // Reset status filter when switching view types
        $this->statusFilter = 'all';
        $this->resetPage();
    }

    public function viewOrderDetails($orderId)
    {
        $this->selectedOrder = Order::with(['orderItems.food', 'deliveryPersonnel'])
            ->find($orderId);
    }

    public function closeModal()
    {
        $this->selectedOrder = null;
    }

    public function render()
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Customer')) {
            return redirect()->route('login');
        }

        $customer = $user->customer;
        
        // Calculate order status counts (for all orders)
        $this->orderStatusCounts = [
            'pending' => Order::where('customer_id', $customer->id)
                ->where('order_status', 'pending')
                ->count(),
            'accept' => Order::where('customer_id', $customer->id)
                ->where('order_status', 'accept')
                ->count(),
            'decline' => Order::where('customer_id', $customer->id)
                ->where('order_status', 'decline')
                ->count(),
        ];

        // Calculate delivery status counts (only for accepted orders)
        $this->deliveryStatusCounts = [
            'pending' => Order::where('customer_id', $customer->id)
                ->where('order_status', 'accept') // Only accepted orders
                ->where('delivery_status', 'pending')
                ->count(),
            'in_transit' => Order::where('customer_id', $customer->id)
                ->where('order_status', 'accept') // Only accepted orders
                ->where('delivery_status', 'in_transit')
                ->count(),
            'delivered' => Order::where('customer_id', $customer->id)
                ->where('order_status', 'accept') // Only accepted orders
                ->where('delivery_status', 'delivered')
                ->count(),
            'cancelled' => Order::where('customer_id', $customer->id)
                ->where('order_status', 'accept') // Only accepted orders
                ->where('delivery_status', 'cancelled')
                ->count(),
        ];

        // Build query with search and filter
        $ordersQuery = Order::where('customer_id', $customer->id)
            ->with(['orderItems.food']);

        // If viewing delivery status, only show accepted orders
        if ($this->viewType === 'delivery_status') {
            $ordersQuery->where('order_status', 'accept');
        }

        // Apply search filter
        if (!empty($this->search)) {
            $ordersQuery->where(function($query) {
                $query->where('id', 'like', '%' . $this->search . '%')
                    ->orWhere('delivery_address', 'like', '%' . $this->search . '%')
                    ->orWhere('payment_method', 'like', '%' . $this->search . '%')
                    ->orWhereHas('orderItems.food', function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            });
        }

        // Apply status filter based on view type
        if ($this->statusFilter !== 'all') {
            if ($this->viewType === 'order_status') {
                $ordersQuery->where('order_status', $this->statusFilter);
            } else {
                // Delivery status filter (already filtered to accepted orders above)
                $ordersQuery->where('delivery_status', $this->statusFilter);
            }
        }

        $orders = $ordersQuery->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.customer.order-history', [
            'orders' => $orders,
        ]);
    }
}