<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'service_id',
        'part_name',
        'quantity',
        'unit_price',
        'total_price',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    /**
     * Get the service that owns this part
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($part) {
            $part->calculateTotalPrice();
        });

        static::updating(function ($part) {
            if ($part->isDirty('quantity') || $part->isDirty('unit_price')) {
                $part->calculateTotalPrice();
            }
        });

        static::saved(function ($part) {
            $part->service->updateTotalCost();
        });

        static::deleted(function ($part) {
            $part->service->updateTotalCost();
        });
    }

    /**
     * Calculate total price
     */
    public function calculateTotalPrice(): void
    {
        $this->total_price = $this->quantity * $this->unit_price;
    }

    /**
     * Scope to search parts by name
     */
    public function scopeSearchByName($query, $name)
    {
        return $query->where('part_name', 'like', "%{$name}%");
    }
}
