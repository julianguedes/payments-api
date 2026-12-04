<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class PaymentGatewayService
{
    public function createPayment(array $payload): Response
    {
        return Http::baseUrl(config('services.juntos_sefaz.base_url'))
            ->withToken(config('services.juntos_sefaz.token'))
            ->acceptJson()
            ->timeout(15)
            ->post('payments', $payload);
    }
}
