<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BaseResource extends JsonResource
{
    /**
     * Add metadata to the response
     */
    protected function withMetadata(Request $request, array $data): array
    {
        return array_merge($data, [
            'meta' => [
                'timestamp' => now()->toIso8601String(),
            ],
        ]);
    }
}
