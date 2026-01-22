<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'total_amount',
        'delivery_address',
        'payment_method',
        'payment_status',
        'delivery_date',
        'order_status',
        'delivery_status',
        'delivery_personnel_id',
        'customer_id',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'delivery_date' => 'date',
        'payment_status' => 'string',
        'order_status' => 'string',
        'delivery_status' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function deliveryPersonnel(): BelongsTo
    {
        return $this->belongsTo(DeliveryPersonnel::class, 'delivery_personnel_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItems::class, 'order_id');
    }

    // Delivery Status Scopes
    public function scopePendingDelivery($query)
    {
        return $query->where('delivery_status', 'pending');
    }

    public function scopeInTransit($query)
    {
        return $query->where('delivery_status', 'in_transit');
    }

    public function scopeDelivered($query)
    {
        return $query->where('delivery_status', 'delivered');
    }

    public function scopeCancelledDelivery($query)
    {
        return $query->where('delivery_status', 'cancelled');
    }

    public function scopeForDeliveryPersonnel($query, $deliveryPersonnelId)
    {
        return $query->where('delivery_personnel_id', $deliveryPersonnelId);
    }

    public function getFormattedTotalAttribute(): string
    {
        return '₱' . number_format($this->total_amount, 2);
    }

    public function getDeliveryStatusColorAttribute(): string
    {
        return match($this->delivery_status) {
            'pending' => 'yellow',
            'in_transit' => 'blue',
            'delivered' => 'green',
            'cancelled' => 'red',
            default => 'gray',
        };
    }

    public function getDeliveryStatusLabelAttribute(): string
    {
        return match($this->delivery_status) {
            'pending' => 'Pending',
            'in_transit' => 'In Transit',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            default => 'Unknown',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->order_status) {
            'accept' => 'green',
            'decline' => 'red',
            default => 'gray',
        };
    }

    public function getPaymentColorAttribute(): string
    {
        return match($this->payment_status) {
            'success' => 'blue',
            'pending' => 'yellow',
            'decline' => 'red',
            default => 'gray',
        };
    }

    public function isPendingDelivery(): bool
    {
        return $this->delivery_status === 'pending';
    }

    public function isInTransit(): bool
    {
        return $this->delivery_status === 'in_transit';
    }

    public function isDelivered(): bool
    {
        return $this->delivery_status === 'delivered';
    }

    public function isCancelled(): bool
    {
        return $this->delivery_status === 'cancelled';
    }

    public function canUpdateDeliveryStatus(): bool
    {
        return $this->order_status === 'accept' && 
               !in_array($this->delivery_status, ['delivered', 'cancelled']);
    }
}