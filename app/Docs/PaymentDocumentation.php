<?php

namespace App\Docs;

use OpenApi\Spec as OA;

class PaymentDocumentation
{
    #[OA\Operation\Get(
        path: '/payments',
        summary: 'List all payments',
        tags: ['Payments'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of payments'
            )
        ]
    )]
    public function index(): void {}

    #[OA\Operation\Post(
        path: '/payments',
        summary: 'Create a new payment',
        tags: ['Payments'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(
                    ref: '#/components/schemas/PaymentRequest'
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Payment created successfully'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            ),
            new OA\Response(
                response: 502,
                description: 'Payment gateway error'
            )
        ]
    )]
    public function store(): void {}


    #[OA\Operation\Get(
        path: '/payments/{id}',
        summary: 'Get payment by ID',
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'integer'
                ),
                example: 1
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Payment found'
            ),
            new OA\Response(
                response: 404,
                description: 'Payment not found'
            )
        ]
    )]
    public function show(): void {}

    #[OA\Operation\Put(
        path: '/payments/{id}',
        summary: 'Update a payment',
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'description',
                            schema: new OA\Schema(
                                type: 'string',
                                example: 'Updated subscription'
                            )
                        ),
                        new OA\Property(
                            property: 'amount',
                            schema: new OA\Schema(
                                type: 'number',
                                format: 'float',
                                example: 149.00
                            )
                        ),
                        new OA\Property(
                            property: 'payment_method',
                            schema: new OA\Schema(
                                type: 'string',
                                example: 'pix'
                            )
                        )
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Payment updated successfully'
            ),
            new OA\Response(
                response: 404,
                description: 'Payment not found'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            )
        ]
    )]
    public function update(): void {}

    #[OA\Operation\Delete(
        path: '/payments/{id}',
        summary: 'Delete a payment',
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Payment deleted successfully'
            ),
            new OA\Response(
                response: 404,
                description: 'Payment not found'
            )
        ]
    )]
    public function destroy(): void {}
}
