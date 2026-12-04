<?php

namespace Tests\Feature;

use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_payments(): void
    {
        Payment::create([
            'description' => 'Monthly subscription',
            'amount' => 99.90,
            'payment_method' => 'Credit Card',
        ]);

        $response = $this->getJson('/api/payments');
        $response->assertStatus(200)
            ->assertJsonFragment([
                'description' => 'Monthly subscription',
            ]);
    }

    public function test_can_show_payment(): void
    {
        $payment = Payment::create([
            'description' => 'Annual subscription',
            'amount' => 199.90,
            'payment_method' => 'Credit Card',
        ]);

        $response = $this->getJson('/api/payments/' . $payment->id);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'description' => 'Annual subscription',
            ]);
    }

    public function test_can_update_payment(): void
    {
        $payment = Payment::create([
            'description' => 'Old subscription',
            'amount' => 90.90,
            'payment_method' => 'Credit Card',
        ]);

        $response = $this->putJson('/api/payments/' . $payment->id, [
            'description' => 'Updated subscription',
            'amount' => 149.00,
            'payment_method' => 'Credit Card',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'description' => 'Updated subscription',
                'amount' => '149.00',
                'payment_method' => 'Credit Card',
                'message' => 'Payment updated successfully.',
            ]);
    }

    public function test_can_delete_payment(): void
    {
        $payment = Payment::create([
            'description' => 'subscription to delete',
            'amount' => 99.90,
            'payment_method' => 'Pix',
        ]);

        $response = $this->deleteJson('/api/payments/' . $payment->id);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'message' => 'Payment deleted successfully.',
            ]);
        $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
    }

    public function test_returns_404_when_payment_not_found(): void
    {
        $response = $this->getJson('/api/payments/9999');

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Payment not found.'
            ]);
    }

    public function test_returns_404_when_updating_nonexistent_payment(): void
    {
        $response = $this->putJson('/api/payments/9999', [
            'description' => 'Updated payment',
            'amount' => 150.00
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Payment not found.'
            ]);
    }

    public function test_returns_404_when_deleting_nonexistent_payment(): void
    {
        $response = $this->deleteJson('/api/payments/9999');

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Payment not found.'
            ]);
    }

    public function test_cannot_create_payment_without_description(): void
    {
        $response = $this->postJson('/api/payments', [
            'amount' => 100.00,
            'payment_method' => 'Pix',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['description']);
    }

    public function test_cannot_create_payment_with_invalid_amount(): void
    {
        $response = $this->postJson('/api/payments', [
            'description' => 'Invalid amount payment',
            'amount' => -50,
            'payment_method' => 'Pix',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);
    }

    public function test_can_update_only_one_field(): void
    {
        $payment = Payment::create([
            'description' => 'Original subscription',
            'amount' => 99.90,
            'payment_method' => 'Credit Card',
        ]);

        $response = $this->putJson('/api/payments/' . $payment->id, [
            'description' => 'Updated subscription',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'description' => 'Updated subscription',
            ]);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'description' => 'Updated subscription',
            'amount' => 99.90,
            'payment_method' => 'Credit Card',
        ]);
    }

    public function test_returns_empty_list_when_no_payments_exist(): void
    {
        $response = $this->getJson('/api/payments');

        $response->assertStatus(200)
            ->assertJson([
                'data' => [],
            ]);
    }

    public function test_can_create_payment_through_gateway(): void
    {
        Http::fake([
            '*' => Http::response([
                'amount' => 10.50,
                'currency' => 'BRL',
                'reference' => 'payment-1',
                'method' => 'pix',
                'id' => 'payments_test123',
                'type' => 'payments',
                'status' => 'pending',
                'environment' => 'staging',
                'simulated' => true,
                'pix_code' => 'SIMULATED_PIX_NOT_PAYABLE',
            ], 201),
        ]);

        $response = $this->postJson('/api/payments', [
            'description' => 'Test payment',
            'amount' => 10.50,
            'payment_method' => 'pix',
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('payments', [
            'description' => 'Test payment',
            'amount' => 10.50,
            'gateway_transaction_id' => 'payments_test123',
            'gateway_status' => 'pending',
        ]);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/payments')
                && $request['amount'] == 10.50
                && $request['currency'] === 'BRL';
        });
    }
}
