<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

trait ApiResponse
{
    /**
     * Return a success response
     */
    protected function successResponse(
        mixed $data = null,
        string $message = null,
        int $statusCode = 200
    ): JsonResponse {
        $response = [
            'success' => true,
        ];

        if ($message) {
            $response['message'] = $message;
        }

        if ($data !== null) {
            $response['data'] = $data;
        }

        $response['meta'] = [
            'timestamp' => now()->toIso8601String(),
        ];

        return response()->json($response, $statusCode);
    }

    /**
     * Return a created response (201)
     */
    protected function createdResponse(
        mixed $data = null,
        string $message = null
    ): JsonResponse {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * Return an accepted response (202)
     */
    protected function acceptedResponse(
        string $message = null
    ): JsonResponse {
        return $this->successResponse(null, $message, 202);
    }

    /**
     * Return a no content response (204)
     */
    protected function noContentResponse(): JsonResponse
    {
        return response()->json(null, 204);
    }

    /**
     * Return a resource response
     */
    protected function resourceResponse(
        JsonResource $resource,
        string $message = null,
        int $statusCode = 200
    ): JsonResponse {
        $additional = [
            'success' => true,
            'meta' => [
                'timestamp' => now()->toIso8601String(),
            ],
        ];

        if ($message) {
            $additional['message'] = $message;
        }

        return $resource->additional($additional)
            ->response()
            ->setStatusCode($statusCode);
    }

    /**
     * Return a collection response
     */
    protected function collectionResponse(
        ResourceCollection $collection,
        string $message = null,
        int $statusCode = 200
    ): JsonResponse {
        $additional = [
            'success' => true,
        ];

        if ($message) {
            $additional['message'] = $message;
        }

        return $collection->additional($additional)
            ->response()
            ->setStatusCode($statusCode);
    }

    /**
     * Return a paginated response
     */
    protected function paginatedResponse(
        ResourceCollection $collection,
        string $message = null
    ): JsonResponse {
        return $this->collectionResponse($collection, $message, 200);
    }
}
