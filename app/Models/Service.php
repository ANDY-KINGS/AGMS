<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Service extends Model
{
    use HasFactory;

    /**
     * Service type constants
     */
    const TYPE_REGULAR = 'Regular';
    const TYPE_FULL = 'Full';

    /**
     * Service status constants
     */
    const STATUS_OPEN = 'Open';
    const STATUS_IN_PROGRESS = 'In Progress';
    const STATUS_COMPLETED = 'Completed';
    const STATUS_CLOSED = 'Closed';

    /**
     * Service intervals
     */
    const REGULAR_MILEAGE_INTERVAL = 5000;
    const REGULAR_DAYS_INTERVAL = 90;
    const FULL_MILEAGE_INTERVAL = 10000;
    const FULL_DAYS_INTERVAL = 180;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'vehicle_id',
        'user_id',
        'service_type',
        'driver_name',
        'driver_phone',
        'driver_email',
        'current_mileage',
        'next_service_date',
        'next_service_mileage',
        'status',
        'service_bay_number',
        'total_cost',
        'total_paid',
        'service_notes',
        'closed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'current_mileage' => 'integer',
        'next_service_mileage' => 'integer',
        'service_bay_number' => 'integer',
        'total_cost' => 'decimal:2',
        'total_paid' => 'decimal:2',
        'next_service_date' => 'date',
        'closed_at' => 'datetime',
    ];

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($service) {
            $service->calculateNextService();
        });

        static::updating(function ($service) {
            if ($service->isDirty('current_mileage') || $service->isDirty('service_type')) {
                $service->calculateNextService();
            }
        });
    }

    /**
     * Calculate next service date and mileage
     */
    public function calculateNextService(): void
    {
        if ($this->service_type === self::TYPE_REGULAR) {
            $this->next_service_mileage = $this->current_mileage + self::REGULAR_MILEAGE_INTERVAL;
            $this->next_service_date = Carbon::now()->addDays(self::REGULAR_DAYS_INTERVAL);
        } else {
            $this->next_service_mileage = $this->current_mileage + self::FULL_MILEAGE_INTERVAL;
            $this->next_service_date = Carbon::now()->addDays(self::FULL_DAYS_INTERVAL);
        }
    }

    /**
     * Get the vehicle associated with this service
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the user who created this service
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the checklist for this service
     */
    public function checklist()
    {
        return $this->hasOne(ServiceChecklist::class);
    }

    /**
     * Get all repairs for this service
     */
    public function repairs()
    {
        return $this->hasMany(Repair::class);
    }

    /**
     * Get all parts for this service
     */
    public function parts()
    {
        return $this->hasMany(Part::class);
    }

    /**
     * Get all payments for this service
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Calculate total cost (parts + labor)
     */
    public function calculateTotalCost(): float
    {
        $partsCost = $this->parts()->sum('total_price');
        $laborCost = $this->repairs()->sum('labor_cost');
        $checklistCost = $this->checklist ? $this->checklist->calculateCheckedCost() : 0;
        return $partsCost + $laborCost + $checklistCost;
    }

    /**
     * Update total cost
     */
    public function updateTotalCost(): void
    {
        $this->total_cost = $this->calculateTotalCost();
        $this->save();
    }

    /**
     * Calculate total paid amount
     */
    public function calculateTotalPaid(): float
    {
        return $this->payments()->sum('amount');
    }

    /**
     * Update total paid
     */
    public function updateTotalPaid(): void
    {
        $this->total_paid = $this->calculateTotalPaid();
        $this->updatePaymentStatus();
        $this->save();
    }

    /**
     * Get outstanding balance
     */
    public function getBalanceAttribute(): float
    {
        return max(0, $this->total_cost - $this->total_paid);
    }

    /**
     * Update payment status based on payments
     */
    public function updatePaymentStatus(): void
    {
        if ($this->total_paid >= $this->total_cost) {
            $this->payments()->update(['status' => 'Paid']);
        } elseif ($this->total_paid > 0) {
            $this->payments()->update(['status' => 'Partial']);
        } else {
            $this->payments()->update(['status' => 'Unpaid']);
        }
    }

    /**
     * Check if service is fully paid
     */
    public function isFullyPaid(): bool
    {
        return $this->total_paid >= $this->total_cost;
    }

    /**
     * Close the service
     */
    public function close(): void
    {
        $this->status = self::STATUS_CLOSED;
        $this->closed_at = now();
        $this->save();
    }

    /**
     * Scope for services by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for today's services
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', Carbon::today());
    }

    /**
     * Scope for pending services
     */
    public function scopePending($query)
    {
        return $query->whereIn('status', [self::STATUS_OPEN, self::STATUS_IN_PROGRESS]);
    }

    /**
     * Scope for overdue services
     */
    public function scopeOverdue($query)
    {
        return $query->where('next_service_date', '<', Carbon::today())
                     ->where('status', '!=', self::STATUS_CLOSED);
    }

    /**
     * Scope for services by date range
     */
    public function scopeByDateRange($query, $from, $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    /**
     * Scope for services by vehicle category
     */
    public function scopeByVehicleCategory($query, $category)
    {
        return $query->whereHas('vehicle', function ($q) use ($category) {
            $q->where('category', $category);
        });
    }

    /**
     * Scope for services by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('service_type', $type);
    }

    /**
     * Check if service can be closed
     */
    public function canBeClosed(): bool
    {
        return in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_IN_PROGRESS]);
    }
}
