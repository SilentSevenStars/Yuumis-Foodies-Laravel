<?php

namespace App\Livewire\Delivery;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Flux\Flux;

class Dashboard extends Component
{
    use WithPagination;

    public $search = '';
    public $deliveryStatus = 'all';
    public $perPage = 10;

    public $selectedOrderId;
    public $selectedOrder; // For viewing items in modal
    public $newDeliveryStatus;
    public $newPaymentStatus;

    protected $queryString = [
        'search' => ['except' => ''],
        'deliveryStatus' => ['except' => 'all'],
        'perPage' => ['except' => 10],
    ];

    protected function deliveryPersonnelId()
    {
        return Auth::user()->deliveryPersonnel->id;
    }

    /* ================= ACCEPT ORDER ================= */

    public function acceptOrder($orderId)
    {
        $order = Order::where('id', $orderId)
            ->where('order_status', 'accept')
            ->whereNull('delivery_personnel_id')
            ->firstOrFail();

        $order->update([
            'delivery_personnel_id' => Auth::user()->deliveryPersonnel->id,
            'delivery_status' => 'in_transit',
        ]);

        $this->dispatch('swal:success', message: 'Order accepted for delivery.');
    }

    /* ================= UPDATE DELIVERY STATUS ================= */

    public function openDeliveryStatusModal($orderId)
    {
        $order = Order::where('id', $orderId)
            ->where('order_status', 'accept')
            ->where('delivery_personnel_id', Auth::user()->deliveryPersonnel->id)
            ->firstOrFail();

        $this->selectedOrderId = $orderId;
        $this->newDeliveryStatus = $order->delivery_status;

        Flux::modal('update-delivery-status')->show();
    }

    public function updateDeliveryStatus()
    {
        $order = Order::where('id', $this->selectedOrderId)
            ->where('order_status', 'accept')
            ->where('delivery_personnel_id', Auth::user()->deliveryPersonnel->id)
            ->firstOrFail();

        // Validate status transition
        $currentStatus = $order->delivery_status;
        $newStatus = $this->newDeliveryStatus;

        // Prevent invalid transitions (optional - remove if you want full flexibility)
        // if ($currentStatus === 'delivered' && $newStatus !== 'delivered') {
        //     Flux::modal('update-delivery-status')->close();
        //     $this->dispatch('swal:error', message: 'Cannot change status after delivery is completed.');
        //     return;
        // }

        // Check if canUpdateDeliveryStatus method exists and validate
        // Comment this out if you want to allow all status changes
        // if (method_exists($order, 'canUpdateDeliveryStatus') && ! $order->canUpdateDeliveryStatus()) {
        //     Flux::modal('update-delivery-status')->close();
        //     $this->dispatch('swal:error', message: 'Cannot update delivery status at this time.');
        //     return;
        // }

        $order->update([
            'delivery_status' => $this->newDeliveryStatus,
        ]);

        Flux::modal('update-delivery-status')->close();
        $this->dispatch('swal:success', message: 'Delivery status updated to ' . ucfirst(str_replace('_', ' ', $this->newDeliveryStatus)) . '.');
    }

    /* ================= PAYMENT STATUS ================= */

    public function openPaymentStatusModal($orderId)
    {
        $order = Order::where('id', $orderId)
            ->where('payment_method', 'cash')
            ->where('delivery_personnel_id', Auth::user()->deliveryPersonnel->id)
            ->firstOrFail();

        $this->selectedOrderId = $orderId;
        $this->newPaymentStatus = $order->payment_status;

        Flux::modal('update-payment-status')->show();
    }

    public function updatePaymentStatus()
    {
        $order = Order::where('id', $this->selectedOrderId)
            ->where('payment_method', 'cash')
            ->where('delivery_personnel_id', Auth::user()->deliveryPersonnel->id)
            ->firstOrFail();

        $order->update([
            'payment_status' => $this->newPaymentStatus,
        ]);

        Flux::modal('update-payment-status')->close();
        $this->dispatch('swal:success', message: 'Payment status updated to ' . ucfirst($this->newPaymentStatus) . '.');
    }

    /* ================= VIEW ORDER ITEMS ================= */

    public function viewOrderItems($orderId)
    {
        $this->selectedOrder = Order::with(['customer', 'orderItems.food'])
            ->where('id', $orderId)
            ->firstOrFail();

        Flux::modal('view-order-items')->show();
    }

    public function closeOrderItemsModal()
    {
        Flux::modal('view-order-items')->close();
        $this->selectedOrder = null;
    }

    public function render()
    {
        $today = now()->toDateString();
        $deliveryPersonnelId = Auth::user()->deliveryPersonnel->id;

        $orders = Order::with(['customer', 'orderItems.food'])
            ->where('order_status', 'accept')
            ->whereDate('delivery_date', $today)
            ->where(function ($q) use ($deliveryPersonnelId) {
                $q->where('delivery_personnel_id', $deliveryPersonnelId)
                    ->orWhereNull('delivery_personnel_id');
            })
            ->when(
                $this->search,
                fn($q) =>
                $q->whereHas(
                    'customer',
                    fn($c) =>
                    $c->where('first_name', 'like', "%{$this->search}%")
                )
            )
            ->when(
                $this->deliveryStatus !== 'all',
                fn($q) =>
                $q->where('delivery_status', $this->deliveryStatus)
            )
            ->latest()
            ->paginate($this->perPage);

        /* ================= INFOGRAPHICS ================= */
        $stats = [
            'pending' => Order::where('order_status', 'accept')
                ->whereDate('delivery_date', $today)
                ->where('delivery_status', 'pending')
                ->count(),

            'in_transit' => Order::where('order_status', 'accept')
                ->whereDate('delivery_date', $today)
                ->where('delivery_status', 'in_transit')
                ->count(),

            'delivered' => Order::where('order_status', 'accept')
                ->whereDate('delivery_date', $today)
                ->where('delivery_status', 'delivered')
                ->count(),

            'cancelled' => Order::where('order_status', 'accept')
                ->whereDate('delivery_date', $today)
                ->where('delivery_status', 'cancelled')
                ->count(),
        ];

        return view('livewire.delivery.dashboard', compact('orders', 'stats'));
    }
}