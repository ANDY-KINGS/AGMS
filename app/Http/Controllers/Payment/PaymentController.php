<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Service;
use App\Services\MpesaService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // ── Show payment screen ───────────────────────────────────────────────────
    public function show(Service $service)
    {
        $service->load(['vehicle', 'payments']);
        $existingPayment = $service->payments()->latest()->first();

        return view('payments.show', compact('service', 'existingPayment'));
    }

    // ── Process Cash Payment ──────────────────────────────────────────────────
    public function payCash(Request $request, Service $service)
    {
        $request->validate([
            // Amount must not exceed the service total_cost — prevents the form
            // from submitting an arbitrary number that doesn't match the actual bill.
            'amount' => [
                'required',
                'numeric',
                'min:0',
                'max:' . $service->total_cost,
            ],
            'notes'  => 'nullable|string|max:500',
        ]);

        // Cancel any pending M-Pesa attempts for this service
        $service->payments()->where('status', 'Pending')->update(['status' => 'Failed']);

        $payment = Payment::create([
            'service_id'     => $service->id,
            'user_id'        => auth()->id(),
            'amount'         => $request->amount,
            'payment_method' => 'Cash',
            'status'         => 'Paid',
            'paid_at'        => now(),
            'notes'          => $request->notes,
        ]);

        // Sync service total_paid
        $service->updateTotalPaid();

        // Use $payment->amount (the value actually persisted in DB), not
        // $request->amount, so the flash message always matches the receipt.
        return redirect()->route('payments.receipt', $payment)
                         ->with('success', 'Cash payment of KES ' . number_format($payment->amount, 2) . ' recorded.');
    }

    // ── Initiate M-Pesa STK Push ──────────────────────────────────────────────
    public function initiateMpesa(Request $request, Service $service)
    {
        $request->validate([
            'phone_number' => ['required', 'string', 'regex:/^(?:254|\+254|0)([17]\d{8})$/'],
            // Also cap M-Pesa amount at the service total_cost
            'amount'       => ['required', 'numeric', 'min:1', 'max:' . $service->total_cost],
        ]);

        $phone = Payment::formatPhoneForDaraja($request->phone_number);

        // Cancel stale pending attempts
        $service->payments()->where('status', 'Pending')->where('payment_method', 'M-Pesa')->update(['status' => 'Failed']);

        // Create a pending payment record immediately
        $payment = Payment::create([
            'service_id'     => $service->id,
            'user_id'        => auth()->id(),
            'amount'         => $request->amount,
            'payment_method' => 'M-Pesa',
            'status'         => 'Pending',
            'phone_number'   => $phone,
        ]);

        // Attempt STK Push
        $mpesa  = new MpesaService();
        $result = $mpesa->stkPush(
            phone:       $phone,
            amount:      $request->amount,
            accountRef:  'SVC-' . $service->id,
            description: 'AGMS Service #' . $service->id,
        );

        if ($result['success']) {
            $payment->update([
                'mpesa_checkout_request_id' => $result['checkout_request_id'],
                'merchant_request_id'       => $result['merchant_request_id'],
                'mpesa_response'            => json_encode($result['raw']),
            ]);

            return redirect()->route('payments.mpesa.pending', $payment)
                             ->with('success', 'STK Push sent to ' . $request->phone_number . '. Ask customer to enter M-Pesa PIN.');
        }

        // STK Push failed — mark payment as failed
        $payment->update(['status' => 'Failed', 'notes' => $result['message']]);

        return back()->with('error', 'M-Pesa Error: ' . $result['message']);
    }

    // ── M-Pesa Pending / Polling Screen ──────────────────────────────────────
    public function mpesaPending(Payment $payment)
    {
        $payment->load('service.vehicle');
        return view('payments.mpesa-pending', compact('payment'));
    }

    // ── Poll STK Push status (AJAX) ───────────────────────────────────────────
    public function pollMpesaStatus(Payment $payment)
    {
        // Already resolved
        if ($payment->status !== 'Pending') {
            return response()->json([
                'status'   => $payment->status,
                'redirect' => $payment->isPaid()
                    ? route('payments.receipt', $payment)
                    : route('payments.show', $payment->service_id),
            ]);
        }

        // Query Daraja for status
        if ($payment->mpesa_checkout_request_id) {
            $mpesa  = new MpesaService();
            $result = $mpesa->queryStkStatus($payment->mpesa_checkout_request_id);

            if ($result['success']) {
                $data       = $result['data'];
                $resultCode = $data['ResultCode'] ?? null;

                if ($resultCode === '0' || $resultCode === 0) {
                    // Daraja query response wraps metadata inside CallbackMetadata
                    // Structure: CallbackMetadata.Item = [ {Name, Value}, ... ]
                    $ref = null;

                    // Try direct key first (some responses)
                    $ref = $ref ?? ($data['MpesaReceiptNumber'] ?? null);

                    // Try nested CallbackMetadata (standard query response)
                    if (! $ref && isset($data['CallbackMetadata']['Item'])) {
                        $items = collect($data['CallbackMetadata']['Item'])->keyBy('Name');
                        $ref   = $items->get('MpesaReceiptNumber')['Value'] ?? null;
                    }

                    // Last resort — check if the callback already saved it to DB
                    if (! $ref) {
                        $payment->refresh();
                        $ref = $payment->mpesa_receipt_number;
                    }

                    $payment->update([
                        'status'               => 'Paid',
                        'mpesa_receipt_number' => $ref,
                        'paid_at'              => now(),
                        'mpesa_response'       => json_encode($data),
                    ]);

                    // Sync service total_paid
                    $payment->service->updateTotalPaid();

                    return response()->json([
                        'status'   => 'Paid',
                        'redirect' => route('payments.receipt', $payment),
                    ]);
                }

                if (isset($resultCode) && $resultCode !== '1032') {
                    // 1032 = request cancelled — otherwise mark failed
                    $payment->update(['status' => 'Failed', 'notes' => $data['ResultDesc'] ?? 'Failed']);
                    return response()->json([
                        'status'   => 'Failed',
                        'redirect' => route('payments.show', $payment->service_id),
                    ]);
                }
            }
        }

        return response()->json(['status' => 'Pending']);
    }

    // ── Manual M-Pesa confirmation (enter reference manually) ────────────────
    public function confirmMpesa(Request $request, Payment $payment)
    {
        $request->validate([
            'mpesa_reference' => 'required|string|min:6|max:20',
        ]);

        $payment->update([
            'status'               => 'Paid',
            'mpesa_receipt_number' => strtoupper($request->mpesa_reference),
            'paid_at'              => now(),
        ]);

        // Sync service total_paid
        $payment->service->updateTotalPaid();

        return redirect()->route('payments.receipt', $payment)
                         ->with('success', 'M-Pesa payment confirmed with reference ' . strtoupper($request->mpesa_reference));
    }

    // ── Receipt ───────────────────────────────────────────────────────────────
    public function receipt(Payment $payment)
    {
        $payment->load('service.vehicle', 'service.repairs', 'service.parts');
        return view('payments.receipt', compact('payment'));
    }

    // ── Payment history (admin) ───────────────────────────────────────────────
    public function index(Request $request)
    {
        $payments = Payment::with(['service', 'user'])
            ->when($request->method, fn($q) => $q->where('payment_method', $request->method))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(25);

        $totals = [
            'cash'  => Payment::where('status', 'Paid')->where('payment_method', 'Cash')->sum('amount'),
            'mpesa' => Payment::where('status', 'Paid')->where('payment_method', 'M-Pesa')->sum('amount'),
            'total' => Payment::where('status', 'Paid')->sum('amount'),
        ];

        return view('payments.index', compact('payments', 'totals'));
    }
}
