<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Food extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'food';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'details',
        'price',
        'discount',
        'image',
        'category_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'discount' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the category that owns the food.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Get the cart items for this food.
     */
    public function cartLists(): HasMany
    {
        return $this->hasMany(CartList::class, 'food_id');
    }

    /**
     * Get the order items for this food.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItems::class, 'food_id');
    }

    /**
     * Get the final price after discount.
     */
    public function getFinalPriceAttribute(): float
    {
        if ($this->discount) {
            return $this->price - ($this->price * ($this->discount / 100));
        }
        
        return (float) $this->price;
    }

    /**
     * Get the formatted final price.
     */
    public function getFormattedFinalPriceAttribute(): string
    {
        return '₱' . number_format($this->final_price, 2);
    }

    /**
     * Get the formatted original price.
     */
    public function getFormattedPriceAttribute(): string
    {
        return '₱' . number_format($this->price, 2);
    }

    /**
     * Get the discount amount.
     */
    public function getDiscountAmountAttribute(): float
    {
        if ($this->discount) {
            return $this->price * ($this->discount / 100);
        }
        
        return 0;
    }

    /**
     * Get the formatted discount amount.
     */
    public function getFormattedDiscountAmountAttribute(): string
    {
        return '₱' . number_format($this->discount_amount, 2);
    }

    /**
     * Check if food has discount.
     */
    public function hasDiscount(): bool
    {
        return $this->discount !== null && $this->discount > 0;
    }

    /**
     * Get the image URL.
     */
    public function getImageUrlAttribute(): string
    {
        return asset('storage/' . $this->image);
    }

    /**
     * Scope a query to only include discounted items.
     */
    public function scopeDiscounted($query)
    {
        return $query->whereNotNull('discount')
                     ->where('discount', '>', 0);
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeInCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope a query to search food by name.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                     ->orWhere('details', 'like', "%{$search}%");
    }

    /**
     * Scope a query to order by price.
     */
    public function scopeOrderByPrice($query, $direction = 'asc')
    {
        return $query->orderBy('price', $direction);
    }

    /**
     * Scope a query to get popular items (most ordered).
     */
    public function scopePopular($query, $limit = 10)
    {
        return $query->withCount('orderItems')
                     ->orderBy('order_items_count', 'desc')
                     ->limit($limit);
    }
}
