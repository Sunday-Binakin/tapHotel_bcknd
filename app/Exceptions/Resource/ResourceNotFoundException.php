<?php

namespace App\Exceptions\Resource;

use App\Exceptions\ApiException;

class ResourceNotFoundException extends ApiException
{
    public function __construct(
        string $message = 'Resource not found',
        ?array $errorDetails = null
    ) {
        parent::__construct(
            $message,
            'RESOURCE_NOT_FOUND',
            404,
            $errorDetails
        );
    }
}
