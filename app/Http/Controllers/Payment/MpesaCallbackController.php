<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * ═══════════════════════════════════════════════════════════════════════════
 *  MpesaCallbackController
 * ═══════════════════════════════════════════════════════════════════════════
 *
 *  Receives the payment result that Safaricom POSTs to your callback URL.
 *
 *  ─── SETUP NOTES ─────────────────────────────────────────────────────────
 *
 *  Route is registered WITHOUT CSRF in routes/web.php:
 *
 *      Route::post('/api/mpesa/callback', [MpesaCallbackController::class, 'callback'])
 *           ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])
 *           ->name('mpesa.callback');
 *
 *  Your callback URL must be HTTPS and publicly reachable.
 *  For local dev use ngrok:  ngrok http 80
 *  Then set:  MPESA_CALLBACK_URL=https://abc123.ngrok.io/api/mpesa/callback
 *
 *  Always return HTTP 200 — Safaricom will retry on any non-200 response.
 *
 * ═══════════════════════════════════════════════════════════════════════════
 */
class MpesaCallbackController extends Controller
{
    public function callback(Request $request)
    {
        // Log the raw payload for debugging
        Log::info('[M-Pesa] Callback received', $request->all());

        // Parse the Safaricom payload using the shared service
        $data = MpesaService::parseCallback($request->all());

        // Safaricom always sends a CheckoutRequestID — if missing, the body is malformed
        if (! isset($data['checkout_request_id'])) {
            Log::error('[M-Pesa] Callback missing checkout_request_id', $data);
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        // Look up the pending payment by the checkout request ID
        $payment = Payment::where('mpesa_checkout_request_id', $data['checkout_request_id'])->first();

        if (! $payment) {
            Log::warning('[M-Pesa] Callback — payment not found', [
                'checkout_request_id' => $data['checkout_request_id'],
            ]);
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        if ($data['success']) {
            // Use $data['amount'] — the amount Safaricom actually deducted from the
            // customer's phone — as the authoritative figure. This overwrites the
            // originally requested amount with what was truly charged, so the receipt
            // always reflects the real transaction. Falls back to $payment->amount only
            // if Safaricom's callback did not include the amount field.
            $payment->update([
                'status'               => 'Paid',
                'mpesa_receipt_number' => $data['mpesa_reference'],
                'amount'               => $data['amount'] ?? $payment->amount,
                'paid_at'              => now(),
                'mpesa_response'       => json_encode($request->all()),
            ]);

            // Keep the Service total_paid in sync
            $payment->service->updateTotalPaid();

            Log::info('[M-Pesa] Payment confirmed', [
                'payment_id'       => $payment->id,
                'mpesa_reference'  => $data['mpesa_reference'],
                'requested_amount' => $payment->getOriginal('amount'),
                'confirmed_amount' => $data['amount'] ?? $payment->amount,
            ]);
        } else {
            // Payment failed or was cancelled by customer
            $payment->update([
                'status'         => 'Failed',
                'notes'          => $data['message'],
                'mpesa_response' => json_encode($request->all()),
            ]);

            Log::info('[M-Pesa] Payment failed/cancelled', [
                'payment_id'  => $payment->id,
                'result_code' => $data['result_code'] ?? 'unknown',
                'message'     => $data['message'],
            ]);
        }

        // ALWAYS return 200 — Safaricom expects this acknowledgement
        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}
