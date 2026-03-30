<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;
use App\Services\MpesaService;

class MpesaController extends Controller
{
    /**
     * Initiate STK Push via MpesaService
     */
    public function initiateStkPush(Payment $payment, $phoneNumber)
    {
        $mpesa = new MpesaService();
        $accountRef = 'Service ' . $payment->service_id;
        $description = 'Payment for service ' . $payment->service_id;
        
        $response = $mpesa->stkPush($phoneNumber, $payment->amount, $accountRef, $description);

        if ($response['success']) {
            // Save the CheckoutRequestID to track this payment
            $payment->update([
                'mpesa_checkout_request_id' => $response['checkout_request_id'] ?? null
            ]);
            
            return true;
        }

        Log::error('Mpesa STK Push Controller Error: ' . ($response['message'] ?? 'Unknown error'));
        return false;
    }

    /**
     * Handle M-Pesa Callback
     */
    public function callback(Request $request)
    {
        Log::info('M-Pesa Callback Data:', $request->all());

        $parsed = MpesaService::parseCallback($request->all());

        if (!$parsed['success']) {
            if (isset($parsed['checkout_request_id'])) {
                Log::error('M-Pesa payment failed/cancelled for CheckoutRequestID ' . $parsed['checkout_request_id'] . ': ' . $parsed['message']);
            } else {
                Log::error('Invalid M-Pesa Callback Body');
            }
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Acknowledged']);
        }

        $payment = Payment::where('mpesa_checkout_request_id', $parsed['checkout_request_id'])->first();

        if (!$payment) {
            Log::error('Payment not found for CheckoutRequestID: ' . $parsed['checkout_request_id']);
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Acknowledged']);
        }

        // Update payment on success
        $payment->update([
            'status' => Payment::STATUS_PAID,
            'mpesa_receipt_number' => $parsed['mpesa_reference']
        ]);

        // Update service total paid
        if ($payment->service) {
            $payment->service->updateTotalPaid();
        }

        // Acknowledge M-Pesa
        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Confirmation Received Successfully'
        ]);
    }
}
