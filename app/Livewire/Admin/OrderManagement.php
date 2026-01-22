<?php
// ============================================
// PASTE THIS CODE IN:
// app/Livewire/Admin/OrderManagement.php
// ============================================

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\DeliveryPersonnel;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class OrderManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $paymentStatusFilter = '';
    public $dateFilter = '';
    
    // Order details modal
    public $selectedOrderId = null;
    
    // Edit order - REMOVED $selectedOrder to fix toJSON error
    public $editingOrderId = null;
    public $editOrderStatus = '';
    public $editPaymentStatus = '';
    public $editDeliveryPersonnelId = null;

    protected $queryString = ['search', 'statusFilter', 'paymentStatusFilter', 'dateFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingPaymentStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingDateFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Get statistics using ORM
        $stats = [
            'pending' => Order::where('order_status', 'pending')->count(),
            'accepted' => Order::where('order_status', 'accept')->count(),
            'declined' => Order::where('order_status', 'decline')->count(),
            'total_revenue' => Order::where('payment_status', 'success')->sum('total_amount'),
        ];

        // Get orders with filters using ORM
        $orders = Order::with(['customer.user', 'deliveryPersonnel.user', 'orderItems.food'])
            ->when($this->search, function ($query) {
                $query->whereHas('customer', function ($q) {
                    $q->where('first_name', 'like', '%' . $this->search . '%')
                      ->orWhere('last_name', 'like', '%' . $this->search . '%')
                      ->orWhere('contact_number', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('order_status', $this->statusFilter);
            })
            ->when($this->paymentStatusFilter, function ($query) {
                $query->where('payment_status', $this->paymentStatusFilter);
            })
            ->when($this->dateFilter, function ($query) {
                $query->whereDate('created_at', $this->dateFilter);
            })
            ->latest()
            ->paginate(10);

        $deliveryPersonnels = DeliveryPersonnel::where('availability_status', 'active')
            ->with('user')
            ->get();

        return view('livewire.admin.order-management', [
            'orders' => $orders,
            'stats' => $stats,
            'deliveryPersonnels' => $deliveryPersonnels,
        ]);
    }

    public function viewOrder($orderId)
    {
        // Only store the ID, not the entire object (fixes toJSON error)
        $this->selectedOrderId = $orderId;
    }

    public function editOrder($orderId)
    {
        $order = Order::findOrFail($orderId);
        
        $this->editingOrderId = $order->id;
        $this->editOrderStatus = $order->order_status;
        $this->editPaymentStatus = $order->payment_status;
        $this->editDeliveryPersonnelId = $order->delivery_personnel_id;
    }

    public function updateOrder()
    {
        $this->validate([
            'editOrderStatus' => 'required|in:pending,accept,decline',
            'editPaymentStatus' => 'required|in:pending,success,decline',
            'editDeliveryPersonnelId' => 'nullable|exists:delivery_personnels,id',
        ]);

        $order = Order::findOrFail($this->editingOrderId);
        
        $order->update([
            'order_status' => $this->editOrderStatus,
            'payment_status' => $this->editPaymentStatus,
            'delivery_personnel_id' => $this->editDeliveryPersonnelId,
        ]);

        Flux::modal('edit-order-' . $this->editingOrderId)->close();
        $this->reset(['editingOrderId', 'editOrderStatus', 'editPaymentStatus', 'editDeliveryPersonnelId']);
        
        // Dispatch event for Alpine.js to show success message
        $this->dispatch('order-updated');
        session()->flash('success', 'Order updated successfully.');
    }

    #[On('confirm-delete')]
    public function deleteOrder($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->delete();
        
        $this->dispatch('order-deleted');
        session()->flash('success', 'Order deleted successfully.');
    }
}