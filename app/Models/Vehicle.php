<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_id',
        'registration_number',
        'make',
        'model',
        'category',
        'chassis_number',
        'current_mileage',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'current_mileage' => 'integer',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the customer that owns this vehicle
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get all services for this vehicle
     */
    public function services()
    {
        return $this->hasMany(Service::class);
    }

    /**
     * Get the latest service for this vehicle
     */
    public function latestService()
    {
        return $this->hasOne(Service::class)->latest();
    }

    /**
     * Scope to search vehicles by registration number
     */
    public function scopeSearchByRegistration($query, $registration)
    {
        return $query->where('registration_number', 'like', "%{$registration}%");
    }

    /**
     * Scope to filter by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Get service history for this vehicle
     */
    public function serviceHistory()
    {
        return $this->services()
            ->with(['checklist', 'repairs', 'parts', 'payments'])
            ->orderBy('created_at', 'desc');
    }

    /**
     * Get vehicle full name (make + model)
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->make} {$this->model}";
    }
}
