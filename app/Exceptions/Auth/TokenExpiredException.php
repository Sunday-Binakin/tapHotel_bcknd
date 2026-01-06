<?php

namespace App\Exceptions\Auth;

use App\Exceptions\ApiException;

class TokenExpiredException extends ApiException
{
    public function __construct(
        string $message = 'Token has expired',
        ?array $errorDetails = null
    ) {
        parent::__construct(
            $message,
            'TOKEN_EXPIRED',
            401,
            $errorDetails
        );
    }
}
