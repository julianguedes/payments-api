<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use App\Services\PaymentGatewayService;
use App\Http\Controllers\Controller;
use App\Models\Payment;

class PaymentController extends Controller
{

    public function index()
    {
        $payments = Payment::latest()->paginate(10);

        return response()->json($payments, 200);
    }
    public function store(Request $request, PaymentGatewayService $gateway)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|string|max:100',
        ]);

        $payment = Payment::create([
            ...$validated,
            'payment_method' => $validated['payment_method'] ?? 'pix',
            'status' => 'pending',
        ]);

        try {
            $response = $gateway->createPayment([
                'amount' => (float) $payment->amount,
                'currency' => 'BRL',
                'reference' => 'payment-' . $payment->id,
                'method' => $payment->payment_method,
            ]);

            $gatewayData = $response->json() ?? [];

            if (!$response->successful()) {
                $payment->update([
                    'status' => 'failed',
                    'gateway_status' => $gatewayData['status'] ?? 'failed',
                    'gateway_response' => $gatewayData,
                ]);

                return response()->json([
                    'message' => 'Payment gateway error.',
                    'data' => $payment,
                ], 502);
            }

            $payment->update([
                'gateway_transaction_id' => $gatewayData['id'] ?? null,
                'gateway_status' => $gatewayData['status'] ?? 'pending',
                'status' => $gatewayData['status'] ?? 'pending',
                'gateway_response' => $gatewayData,
            ]);

            return response()->json([
                'message' => 'Payment created successfully.',
                'data' => $payment,
            ], 201);
        } catch (ConnectionException $exception) {
            $payment->update([
                'status' => 'failed',
                'gateway_status' => 'connection_error',
                'gateway_response' => [
                    'error' => 'Unable to connect to payment gateway.',
                ],
            ]);

            return response()->json([
                'message' => 'Unable to connect to payment gateway.',
                'data' => $payment,
            ], 502);
        }
    }

    public function show($id)
    {
        $payment = Payment::find($id);

        if (!$payment) {
            return response()->json([
                'message' => 'Payment not found.'
            ], 404);
        }

        return response()->json([
            'data' => $payment
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::find($id);

        if (!$payment) {
            return response()->json([
                'message' => 'Payment not found.'
            ], 404);
        }

        $validated = $request->validate([
            'description' => 'sometimes|required|string|max:255',
            'amount' => 'sometimes|required|numeric|min:0.01',
            'payment_method' => 'sometimes|nullable|string|max:100',
        ]);

        $payment->update($validated);

        return response()->json([
            'message' => 'Payment updated successfully.',
            'data' => $payment
        ], 200);
    }

    public function destroy($id)
    {
        $payment = Payment::find($id);

        if (!$payment) {
            return response()->json([
                'message' => 'Payment not found.'
            ], 404);
        }

        $payment->delete();

        return response()->json([
            'message' => 'Payment deleted successfully.'
        ], 200);
    }
}
