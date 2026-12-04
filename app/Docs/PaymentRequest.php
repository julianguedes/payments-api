<?php

namespace App\Docs;

use OpenApi\Spec as OA;

#[OA\Schema(
    title: 'Payment Request',
    required: ['description', 'amount']
)]
class PaymentRequest
{
    #[OA\Property]
    #[OA\Schema(
        type: 'string',
        example: 'Monthly subscription'
    )]
    public string $description;

    #[OA\Property]
    #[OA\Schema(
        type: 'number',
        format: 'float',
        example: 99.90
    )]
    public float $amount;

    #[OA\Property]
    #[OA\Schema(
        type: 'string',
        example: 'pix',
        nullable: true
    )]
    public ?string $payment_method = null;
}
