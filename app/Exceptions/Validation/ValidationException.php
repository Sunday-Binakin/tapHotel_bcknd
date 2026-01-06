<?php

namespace App\Exceptions\Validation;

use App\Exceptions\ApiException;

class ValidationException extends ApiException
{
    public function __construct(
        string $message = 'Validation failed',
        ?array $errorDetails = null
    ) {
        parent::__construct(
            $message,
            'VALIDATION_ERROR',
            422,
            $errorDetails
        );
    }
}
