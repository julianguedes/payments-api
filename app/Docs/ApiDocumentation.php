<?php

namespace App\Docs;

use OpenApi\Spec as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Payments API',
    description: 'API for creating and managing payment transactions.'
)]
#[OA\Server(
    url: 'http://localhost:8000/api',
    description: 'Local development server'
)]
class ApiDocumentation {}
