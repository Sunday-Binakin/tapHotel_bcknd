<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class ApiException extends Exception
{
    protected int $statusCode;

    protected string $errorCode;

    protected ?array $errorDetails;

    public function __construct(
        string $message,
        string $errorCode = 'API_ERROR',
        int $statusCode = 400,
        ?array $errorDetails = null,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
        $this->statusCode = $statusCode;
        $this->errorCode = $errorCode;
        $this->errorDetails = $errorDetails;
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => $this->errorCode,
                'message' => $this->message,
                'details' => $this->errorDetails,
            ],
            'meta' => [
                'timestamp' => now()->toIso8601String(),
            ],
        ], $this->statusCode);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }
}
