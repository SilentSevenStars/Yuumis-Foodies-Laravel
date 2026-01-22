<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryPersonnel extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'delivery_personnels';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'image',
        'address',
        'contact_number',
        'availability_status',
        'vehicle_id',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'availability_status' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the delivery personnel profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the vehicle assigned to the delivery personnel.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    /**
     * Get all orders assigned to this delivery personnel.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'delivery_personnel_id');
    }

    /**
     * Get the delivery personnel's full name.
     */
    public function getFullNameAttribute(): string
    {
        $name = $this->first_name;
        
        if ($this->middle_name) {
            $name .= ' ' . $this->middle_name;
        }
        
        $name .= ' ' . $this->last_name;
        
        return $name;
    }

    /**
     * Get the delivery personnel's full name with middle initial.
     */
    public function getFullNameWithInitialAttribute(): string
    {
        $name = $this->first_name;
        
        if ($this->middle_name) {
            $name .= ' ' . substr($this->middle_name, 0, 1) . '.';
        }
        
        $name .= ' ' . $this->last_name;
        
        return $name;
    }

    /**
     * Check if delivery personnel is active.
     */
    public function isActive(): bool
    {
        return $this->availability_status === 'active';
    }

    /**
     * Check if delivery personnel is inactive.
     */
    public function isInactive(): bool
    {
        return $this->availability_status === 'inactive';
    }

    /**
     * Check if delivery personnel is archived.
     */
    public function isArchived(): bool
    {
        return $this->availability_status === 'archieve'; // Note: typo in database
    }

    /**
     * Scope a query to only include active delivery personnel.
     */
    public function scopeActive($query)
    {
        return $query->where('availability_status', 'active');
    }

    /**
     * Scope a query to only include inactive delivery personnel.
     */
    public function scopeInactive($query)
    {
        return $query->where('availability_status', 'inactive');
    }

    /**
     * Scope a query to search delivery personnel by name.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('contact_number', 'like', "%{$search}%");
        });
    }

    /**
     * Get count of assigned orders.
     */
    public function getAssignedOrdersCountAttribute(): int
    {
        return $this->orders()
            ->where('order_status', 'accept')
            ->count();
    }

    /**
     * Get count of completed deliveries.
     */
    public function getCompletedDeliveriesCountAttribute(): int
    {
        return $this->orders()
            ->where('order_status', 'accept')
            ->where('payment_status', 'success')
            ->count();
    }
}
