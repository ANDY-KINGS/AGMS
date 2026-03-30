<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    /**
     * Payment method constants
     */
    const METHOD_CASH = 'Cash';
    const METHOD_MPESA = 'M-Pesa';

    /**
     * Payment status constants
     */
    const STATUS_UNPAID   = 'Unpaid';
    const STATUS_PARTIAL  = 'Partial';
    const STATUS_PAID     = 'Paid';
    const STATUS_PENDING  = 'Pending';
    const STATUS_FAILED   = 'Failed';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'service_id',
        'user_id',
        'payment_method',
        'amount',
        'phone_number',
        'mpesa_transaction_code',
        'mpesa_checkout_request_id',
        'merchant_request_id',
        'mpesa_receipt_number',
        'mpesa_response',
        'paid_at',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount'  => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    /**
     * Get the service that owns this payment
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get the user who recorded this payment
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($payment) {
            $payment->service->updateTotalPaid();
        });

        static::deleted(function ($payment) {
            $payment->service->updateTotalPaid();
        });
    }

    /**
     * Validate payment amount (prevent overpayment)
     */
    public function validateAmount(): bool
    {
        $service = $this->service;
        $currentPaid = $service->payments()->where('id', '!=', $this->id)->sum('amount');
        $newTotal = $currentPaid + $this->amount;
        
        return $newTotal <= $service->total_cost;
    }

    /**
     * Get remaining balance after this payment
     */
    public function getRemainingBalance(): float
    {
        return max(0, $this->service->total_cost - $this->service->total_paid);
    }

    /**
     * Scope for payments by method
     */
    public function scopeByMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope for payments by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for M-Pesa payments
     */
    public function scopeMpesa($query)
    {
        return $query->where('payment_method', self::METHOD_MPESA);
    }

    /**
     * Scope for Cash payments
     */
    public function scopeCash($query)
    {
        return $query->where('payment_method', self::METHOD_CASH);
    }

    /**
     * Check if payment is M-Pesa
     */
    public function isMpesa(): bool
    {
        return $this->payment_method === self::METHOD_MPESA;
    }

    /**
     * Check if payment is Cash
     */
    public function isCash(): bool
    {
        return $this->payment_method === self::METHOD_CASH;
    }

    /**
     * Check if payment is fully paid
     */
    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    /**
     * Normalise a Kenyan phone number to the 254XXXXXXXXX format
     * required by the Daraja API.
     *
     * Accepts:  0712345678 | +254712345678 | 254712345678
     * Returns:  254712345678
     */
    public static function formatPhoneForDaraja(string $phone): string
    {
        // Strip all non-digit characters
        $phone = preg_replace('/\D/', '', $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }

        // Already starts with 254 — leave it alone
        return $phone;
    }
}
