<?php

namespace App\Exceptions\Auth;

use App\Exceptions\ApiException;

class AccountDeactivatedException extends ApiException
{
    public function __construct(
        string $message = 'Your account has been deactivated',
        ?array $errorDetails = null
    ) {
        parent::__construct(
            $message,
            'ACCOUNT_DEACTIVATED',
            403,
            $errorDetails
        );
    }
}
