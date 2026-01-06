<?php

namespace App\Exceptions\Auth;

use App\Exceptions\ApiException;

class AuthenticationException extends ApiException
{
    public function __construct(
        string $message = 'Authentication failed',
        ?array $errorDetails = null
    ) {
        parent::__construct(
            $message,
            'AUTHENTICATION_FAILED',
            401,
            $errorDetails
        );
    }
}
