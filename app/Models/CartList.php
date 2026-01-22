<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartList extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'cart_lists';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'cart_id',
        'food_id',
        'quantity',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the cart that owns the cart item.
     */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    /**
     * Get the food item.
     */
    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class, 'food_id');
    }

    /**
     * Get the subtotal for this cart item.
     */
    public function getSubtotalAttribute(): float
    {
        $price = $this->food->price;
        
        if ($this->food->discount) {
            $price = $price - ($price * ($this->food->discount / 100));
        }
        
        return $price * $this->quantity;
    }

    /**
     * Get the formatted subtotal.
     */
    public function getFormattedSubtotalAttribute(): string
    {
        return '₱' . number_format($this->subtotal, 2);
    }

    /**
     * Get the unit price after discount.
     */
    public function getUnitPriceAttribute(): float
    {
        $price = $this->food->price;
        
        if ($this->food->discount) {
            return $price - ($price * ($this->food->discount / 100));
        }
        
        return $price;
    }

    /**
     * Get the formatted unit price.
     */
    public function getFormattedUnitPriceAttribute(): string
    {
        return '₱' . number_format($this->unit_price, 2);
    }

    /**
     * Increment the quantity.
     */
    public function incrementQuantity(int $amount = 1): bool
    {
        return $this->increment('quantity', $amount);
    }

    /**
     * Decrement the quantity.
     */
    public function decrementQuantity(int $amount = 1): bool
    {
        if ($this->quantity - $amount <= 0) {
            return $this->delete();
        }
        
        return $this->decrement('quantity', $amount);
    }
}
