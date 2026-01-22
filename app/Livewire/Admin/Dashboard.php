<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Food;
use App\Models\OrderItems; // Matching your actual model class name
use App\Models\FoodInteraction;
use App\Models\DeliveryPersonnel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $dateRange = '7'; // days
    public $startDate;
    public $endDate;
    
    public function mount()
    {
        $this->endDate = Carbon::now()->format('Y-m-d');
        $this->startDate = Carbon::now()->subDays($this->dateRange)->format('Y-m-d');
    }
    
    public function updatedDateRange()
    {
        $this->startDate = Carbon::now()->subDays($this->dateRange)->format('Y-m-d');
        $this->endDate = Carbon::now()->format('Y-m-d');
    }

    public function getOverviewStatsProperty()
    {
        $query = Order::whereBetween('created_at', [$this->startDate, $this->endDate]);
        
        $totalRevenue = $query->where('payment_status', 'success')->sum('total_amount');
        $previousRevenue = Order::whereBetween('created_at', [
            Carbon::parse($this->startDate)->subDays($this->dateRange),
            Carbon::parse($this->startDate)
        ])->where('payment_status', 'success')->sum('total_amount');
        
        $revenueChange = $previousRevenue > 0 
            ? (($totalRevenue - $previousRevenue) / $previousRevenue) * 100 
            : 0;
        
        return [
            'total_revenue' => number_format($totalRevenue, 2),
            'revenue_change' => round($revenueChange, 1),
            'total_orders' => $query->count(),
            'pending_orders' => Order::where('order_status', 'pending')->count(),
            'active_customers' => Customer::whereHas('orders', function($q) {
                $q->whereBetween('created_at', [$this->startDate, $this->endDate]);
            })->count(),
            'active_delivery' => DeliveryPersonnel::where('availability_status', 'active')->count(),
        ];
    }

    public function getOrderStatusBreakdownProperty()
    {
        return Order::whereBetween('created_at', [$this->startDate, $this->endDate])
            ->select('order_status', DB::raw('count(*) as count'))
            ->groupBy('order_status')
            ->get()
            ->mapWithKeys(fn($item) => [$item->order_status => $item->count])
            ->toArray();
    }

    public function getDeliveryStatusBreakdownProperty()
    {
        return Order::whereBetween('created_at', [$this->startDate, $this->endDate])
            ->select('delivery_status', DB::raw('count(*) as count'))
            ->groupBy('delivery_status')
            ->get()
            ->mapWithKeys(fn($item) => [$item->delivery_status => $item->count])
            ->toArray();
    }

    public function getRevenueChartDataProperty()
    {
        $days = collect();
        $start = Carbon::parse($this->startDate);
        $end = Carbon::parse($this->endDate);
        
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $days->push($date->format('Y-m-d'));
        }
        
        $revenue = Order::whereBetween('created_at', [$this->startDate, $this->endDate])
            ->where('payment_status', 'success')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('date')
            ->pluck('total', 'date');
        
        return $days->map(function($date) use ($revenue) {
            return [
                'date' => Carbon::parse($date)->format('M d'),
                'revenue' => $revenue->get($date, 0)
            ];
        })->toArray();
    }

    public function getTopSellingFoodsProperty()
    {
        return OrderItems::whereBetween('order_items.created_at', [$this->startDate, $this->endDate])
            ->select('food_id', DB::raw('SUM(quantity) as total_quantity'))
            ->with('food:id,name,price,image,discount')
            ->groupBy('food_id')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get()
            ->map(function($item) {
                // Calculate revenue with proper table prefixes
                $revenue = OrderItems::where('order_items.food_id', $item->food_id)
                    ->whereBetween('order_items.created_at', [$this->startDate, $this->endDate])
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->where('orders.payment_status', 'success')
                    ->sum(DB::raw('order_items.quantity * ' . $item->food->price));
                
                return [
                    'name' => $item->food->name,
                    'quantity' => $item->total_quantity,
                    'revenue' => number_format($revenue, 2),
                    'image' => $item->food->image,
                ];
            });
    }

    public function getRecentOrdersProperty()
    {
        return Order::with(['customer.user', 'orderItems.food'])
            ->latest()
            ->limit(5)
            ->get()
            ->map(function($order) {
                return [
                    'id' => $order->id,
                    'customer_name' => $order->customer->first_name . ' ' . $order->customer->last_name,
                    'total_amount' => number_format($order->total_amount, 2),
                    'order_status' => $order->order_status,
                    'payment_status' => $order->payment_status,
                    'delivery_status' => $order->delivery_status,
                    'created_at' => $order->created_at->diffForHumans(),
                    'items_count' => $order->orderItems->count(),
                ];
            });
    }

    public function getCustomerInteractionsProperty()
    {
        return FoodInteraction::whereBetween('created_at', [$this->startDate, $this->endDate])
            ->select('action_type', DB::raw('count(*) as count'))
            ->groupBy('action_type')
            ->get()
            ->mapWithKeys(fn($item) => [$item->action_type => $item->count])
            ->toArray();
    }

    public function getPaymentMethodsProperty()
    {
        return Order::whereBetween('created_at', [$this->startDate, $this->endDate])
            ->where('payment_status', 'success')
            ->select('payment_method', DB::raw('count(*) as count'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('payment_method')
            ->get()
            ->map(function($item) {
                return [
                    'method' => ucfirst($item->payment_method),
                    'count' => $item->count,
                    'total' => number_format($item->total, 2),
                ];
            });
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'overviewStats' => $this->overviewStats,
            'orderStatusBreakdown' => $this->orderStatusBreakdown,
            'deliveryStatusBreakdown' => $this->deliveryStatusBreakdown,
            'revenueChartData' => $this->revenueChartData,
            'topSellingFoods' => $this->topSellingFoods,
            'recentOrders' => $this->recentOrders,
            'customerInteractions' => $this->customerInteractions,
            'paymentMethods' => $this->paymentMethods,
        ]);
    }
}