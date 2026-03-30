<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'service_id',
        'diagnosis',
        'repair_action',
        'labor_cost',
        'additional_notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'labor_cost' => 'decimal:2',
    ];

    /**
     * Get the service that owns this repair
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

        static::saved(function ($repair) {
            $repair->service->updateTotalCost();
        });

        static::deleted(function ($repair) {
            $repair->service->updateTotalCost();
        });
    }
}
