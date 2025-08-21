<?php

namespace App\Http\Resources;

use App\Enums\ApiStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BaseResource extends JsonResource
{
    protected static ?string $message = null;
    protected static int $statusCode = 200;
    protected static array $extraMeta = [];

    // setter untuk override message & code sebelum memanggil collection()
    public static function withMessage(string $message, int $statusCode = 200): void
    {
        static::$message = $message;
        static::$statusCode = $statusCode;
    }

    public static function addMeta(array $meta): void
    {
        static::$extraMeta = array_merge(static::$extraMeta, $meta);
    }

    /**
     * Override parent collection so every collection get default additional metadata.
     */
    public static function collection($resource)
    {
        $collection = parent::collection($resource);

        return $collection->additional([
            'status' => ApiStatusEnum::SUCCESS->value,
            'code' => static::$statusCode,
            'message' => static::$message ?? 'OK',
            'metadata' => array_merge([
                'timestamp' => now()->toISOString(),
            ], static::$extraMeta),
        ]);
    }

    public function toResponse($request)
    {
        $data = $this->resource;

        return response()->json([
            'status' => ApiStatusEnum::SUCCESS->value,
            'code' => static::$statusCode,
            'message' => static::$message ?? 'OK',
            'data' => $data,
            'metadata' => array_merge([
                'timestamp' => now()->toISOString(),
            ], static::$extraMeta ?? []),
        ], static::$statusCode);
    }


    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }

    public function with(Request $request): array
    {
        return [
            'status' => ApiStatusEnum::SUCCESS->value,
            'code' => static::$statusCode,
            'message' => static::$message ?? 'OK',
            'metadata' => array_merge([
                'timestamp' => now()->toISOString(),
            ], static::$extraMeta),
        ];
    }
}
