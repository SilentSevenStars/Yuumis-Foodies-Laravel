<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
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
     * Get the food items in this category.
     */
    public function food(): HasMany
    {
        return $this->hasMany(Food::class, 'category_id');
    }

    /**
     * Get the food items (alias).
     */
    public function foods(): HasMany
    {
        return $this->hasMany(Food::class, 'category_id');
    }

    /**
     * Get the count of food items in this category.
     */
    public function getFoodCountAttribute(): int
    {
        return $this->food()->count();
    }

    /**
     * Scope a query to only include categories with food items.
     */
    public function scopeHasFood($query)
    {
        return $query->has('food');
    }

    /**
     * Scope a query to search categories by name.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%");
    }
}
