<?php

namespace App\Exceptions\Auth;

use App\Exceptions\ApiException;

class InvalidTokenException extends ApiException
{
    public function __construct(
        string $message = 'Invalid token provided',
        ?array $errorDetails = null
    ) {
        parent::__construct(
            $message,
            'INVALID_TOKEN',
            400,
            $errorDetails
        );
    }
}
