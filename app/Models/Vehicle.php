<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class Vehicle extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vehicles';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'type',
        'name',
        'registration_number',
        'availability_status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'registration_number' => 'encrypted',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the delivery personnel using this vehicle.
     */
    public function deliveryPersonnels(): HasMany
    {
        return $this->hasMany(DeliveryPersonnel::class, 'vehicle_id');
    }

    /**
     * Get the delivery personnel using this vehicle (alias).
     */
    public function personnel(): HasMany
    {
        return $this->hasMany(DeliveryPersonnel::class, 'vehicle_id');
    }

    /**
     * Check if vehicle is assigned to any delivery personnel.
     */
    public function isAssigned(): bool
    {
        return $this->deliveryPersonnels()->exists();
    }

    /**
     * Get the current assigned delivery personnel.
     */
    public function getCurrentPersonnelAttribute()
    {
        return $this->deliveryPersonnels()
            ->where('availability_status', 'active')
            ->first();
    }

    /**
     * Get the decrypted registration number.
     */
    public function getDecryptedRegistrationNumberAttribute()
    {
        try {
            return decrypt($this->registration_number);
        } catch (\Exception $e) {
            return 'N/A';
        }
    }

    /**
     * Scope a query to only include available vehicles.
     */
    public function scopeAvailable($query)
    {
        return $query->doesntHave('deliveryPersonnels');
    }

    /**
     * Scope a query to filter by vehicle type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to search vehicles.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('type', 'like', "%{$search}%")
            ->orWhere('name', 'like', "%{$search}%");
    }
}
