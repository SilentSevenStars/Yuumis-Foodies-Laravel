<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'carts';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the customer that owns the cart.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the cart items.
     */
    public function cartLists(): HasMany
    {
        return $this->hasMany(CartList::class, 'cart_id');
    }

    /**
     * Get the cart items (alias for cartLists).
     */
    public function items(): HasMany
    {
        return $this->hasMany(CartList::class, 'cart_id');
    }

    /**
     * Get the total number of items in the cart.
     */
    public function getTotalItemsAttribute(): int
    {
        return $this->cartLists()->sum('quantity');
    }

    /**
     * Get the total price of all items in the cart.
     */
    public function getTotalPriceAttribute(): float
    {
        $total = 0;

        foreach ($this->cartLists as $item) {
            $price = $item->food->price;
            
            if ($item->food->discount) {
                $price = $price - ($price * ($item->food->discount / 100));
            }
            
            $total += $price * $item->quantity;
        }

        return $total;
    }

    /**
     * Get the formatted total price.
     */
    public function getFormattedTotalAttribute(): string
    {
        return '₱' . number_format($this->total_price, 2);
    }

    /**
     * Check if cart is empty.
     */
    public function isEmpty(): bool
    {
        return $this->cartLists()->count() === 0;
    }

    /**
     * Clear all items from the cart.
     */
    public function clearCart(): void
    {
        $this->cartLists()->delete();
    }

    /**
     * Add item to cart or update quantity if exists.
     */
    public function addItem(int $foodId, int $quantity = 1): CartList
    {
        $existingItem = $this->cartLists()
            ->where('food_id', $foodId)
            ->first();

        if ($existingItem) {
            $existingItem->increment('quantity', $quantity);
            return $existingItem->fresh();
        }

        return $this->cartLists()->create([
            'food_id' => $foodId,
            'quantity' => $quantity,
        ]);
    }

    /**
     * Remove item from cart.
     */
    public function removeItem(int $foodId): bool
    {
        return $this->cartLists()
            ->where('food_id', $foodId)
            ->delete();
    }

    /**
     * Update item quantity.
     */
    public function updateItemQuantity(int $foodId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return $this->removeItem($foodId);
        }

        return $this->cartLists()
            ->where('food_id', $foodId)
            ->update(['quantity' => $quantity]);
    }
}
