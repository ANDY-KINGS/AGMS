<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Service;
use App\Http\Requests\StorePaymentRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\MpesaController;

class PaymentController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Auth is handled in routes/web.php
    }

    /**
     * Display a listing of payments for a service.
     */
    public function index(Service $service)
    {
        $service->load(['payments.user', 'vehicle.customer']);

        return view('payments.index', compact('service'));
    }

    /**
     * Store a newly created payment.
     */
    public function store(StorePaymentRequest $request, Service $service)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        // Check for overpayment
        $newTotal = $service->total_paid + $data['amount'];
        if ($newTotal > $service->total_cost) {
            $maxAllowed = $service->total_cost - $service->total_paid;
            return redirect()
                ->back()
                ->withInput()
                ->with('error', "Payment amount exceeds the outstanding balance. Maximum allowed: " . number_format($maxAllowed, 2));
        }

        // Set initial payment status
        $data['status'] = Payment::STATUS_UNPAID;

        $payment = $service->payments()->create($data);

        // If M-Pesa, trigger STK Push
        if ($data['payment_method'] === Payment::METHOD_MPESA) {
            // Normalize phone number to 254XXXXXXXXX format
            $phoneNumber = preg_replace('/\D/', '', $request->input('mpesa_phone_number'));
            if (str_starts_with($phoneNumber, '0')) {
                $phoneNumber = '254' . substr($phoneNumber, 1);
            } elseif (str_starts_with($phoneNumber, '+')) {
                $phoneNumber = ltrim($phoneNumber, '+');
            }

            $success = app(MpesaController::class)->initiateStkPush($payment, $phoneNumber);

            if ($success) {
                return redirect()
                    ->route('services.show', $service)
                    ->with('info', 'M-Pesa payment initiated. Please check your phone to complete the transaction.');
            } else {
                // Delete the payment record so it is not incorrectly saved
                $payment->delete();
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Failed to initiate M-Pesa payment. Please check the phone number and try again.');
            }
        }

        // Update service total paid
        $service->updateTotalPaid();

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Payment recorded successfully.');
    }

    /**
     * Display the specified payment.
     */
    public function show(Service $service, Payment $payment)
    {
        $service->load('vehicle.customer');
        $payment->load('user');

        return view('payments.show', compact('service', 'payment'));
    }

    /**
     * Show the form for editing the payment.
     */
    public function edit(Service $service, Payment $payment)
    {
        $service->load('vehicle.customer');
        $paymentMethods = [Payment::METHOD_CASH, Payment::METHOD_MPESA];

        return view('payments.edit', compact('service', 'payment', 'paymentMethods'));
    }

    /**
     * Update the payment.
     */
    public function update(StorePaymentRequest $request, Service $service, Payment $payment)
    {
        $data = $request->validated();

        // Check for overpayment (excluding current payment)
        $currentPaidWithoutThis = $service->payments()->where('id', '!=', $payment->id)->sum('amount');
        $newTotal = $currentPaidWithoutThis + $data['amount'];
        
        if ($newTotal > $service->total_cost) {
            $maxAllowed = $service->total_cost - $currentPaidWithoutThis;
            return redirect()
                ->back()
                ->withInput()
                ->with('error', "Payment amount exceeds the outstanding balance. Maximum allowed: " . number_format($maxAllowed, 2));
        }

        $payment->update($data);

        // Update service total paid
        $service->updateTotalPaid();

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Payment updated successfully.');
    }

    /**
     * Remove the payment.
     */
    public function destroy(Service $service, Payment $payment)
    {
        $payment->delete();

        // Update service total paid
        $service->updateTotalPaid();

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Payment deleted successfully.');
    }

    /**
     * Get payment history for a service via AJAX.
     */
    public function history(Service $service)
    {
        $payments = $service->payments()->with('user')->latest()->get();

        return response()->json([
            'payments' => $payments,
            'total_paid' => $service->total_paid,
            'balance' => $service->balance,
        ]);
    }

    /**
     * Display all payments across all services.
     */
    public function allPayments(Request $request)
    {
        $query = Payment::with(['service.vehicle.customer', 'user']);

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->byMethod($request->payment_method);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        // Filter by date range
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
        }

        $payments = $query->latest()->paginate(20)->withQueryString();
        $paymentMethods = [Payment::METHOD_CASH, Payment::METHOD_MPESA];
        $statuses = [Payment::STATUS_UNPAID, Payment::STATUS_PARTIAL, Payment::STATUS_PAID];

        return view('payments.all', compact('payments', 'paymentMethods', 'statuses'));
    }
}
