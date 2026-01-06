<?php

namespace App\Exceptions\Auth;

use App\Exceptions\ApiException;

class InvalidCredentialsException extends ApiException
{
    public function __construct(
        string $message = 'Invalid credentials provided',
        ?array $errorDetails = null
    ) {
        parent::__construct(
            $message,
            'INVALID_CREDENTIALS',
            401,
            $errorDetails
        );
    }
}
