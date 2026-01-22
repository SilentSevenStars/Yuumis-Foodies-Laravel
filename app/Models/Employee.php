<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Employee extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'contact_number',
        'address',
        'image',
        'user_id',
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
     * Get the user that owns the employee.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the full name of the employee.
     */
    public function getFullNameAttribute(): string
    {
        if ($this->middle_name) {
            $middleInitial = strtoupper(substr($this->middle_name, 0, 1)) . '.';
            return "{$this->first_name} {$middleInitial} {$this->last_name}";
        }
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get the formatted contact number (9XX XXX XXXX).
     */
    public function getFormattedContactNumberAttribute(): string
    {
        $cleaned = preg_replace('/\D/', '', $this->contact_number);
        if (strlen($cleaned) === 11) {
            return substr($cleaned, 0, 3) . ' ' . substr($cleaned, 3, 3) . ' ' . substr($cleaned, 6, 4);
        }
        return $this->contact_number;
    }

    /**
     * Get the image URL.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && $this->image !== 'default-avatar.png') {
            return Storage::url($this->image);
        }
        return asset('images/default-avatar.png');
    }

    /**
     * Delete the employee's image from storage.
     */
    public function deleteImage(): void
    {
        if ($this->image && $this->image !== 'default-avatar.png') {
            Storage::disk('public')->delete($this->image);
        }
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Delete image when employee is deleted
        static::deleting(function ($employee) {
            $employee->deleteImage();
        });
    }
}