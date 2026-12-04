<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
        public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|string|max:100',
        ]);

        $payment = Payment::create([
            ...$validated,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Payment created successfully!',
            'data' => $payment
        ], 201);
    }
}
