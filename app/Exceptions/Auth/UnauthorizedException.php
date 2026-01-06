<?php

namespace App\Exceptions\Auth;

use App\Exceptions\ApiException;

class UnauthorizedException extends ApiException
{
    public function __construct(
        string $message = 'You are not authorized to perform this action',
        ?array $errorDetails = null
    ) {
        parent::__construct(
            $message,
            'UNAUTHORIZED',
            403,
            $errorDetails
        );
    }
}
