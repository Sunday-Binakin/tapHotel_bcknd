<?php

namespace App\Exceptions\Auth;

use App\Exceptions\ApiException;

class EmailNotVerifiedException extends ApiException
{
    public function __construct(
        string $message = 'Email address not verified',
        ?array $errorDetails = null
    ) {
        parent::__construct(
            $message,
            'EMAIL_NOT_VERIFIED',
            403,
            $errorDetails
        );
    }
}
