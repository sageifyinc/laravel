<?php

namespace App\Http\Resources;

use App\Enums\ApiStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ErrorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'status' => ApiStatusEnum::ERROR->value,
            'code' => $this['code'] ?? 500,
            'message' => $this['message'] ?? 'Unexpected error',
            'errors' => $this['errors'] ?? null,
            'metadata' => [
                'timestamp' => now()->toISOString(),
            ],
        ];
    }
}
