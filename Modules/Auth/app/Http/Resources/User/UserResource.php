<?php

namespace Modules\Auth\Http\Resources\User;

use Modules\Auth\Http\Resources\BaseUserResource;

/**
 * @OA\Schema(
 *     schema="UserResource",
 *     type="object",
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="email", type="string", format="email", example="user@example.com"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2024-01-26T10:00:00.000000Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2024-01-26T10:00:00.000000Z")
 * )
 */
class UserResource extends BaseUserResource
{
    public function toArray($request): array
    {
        return parent::toArray($request);
    }
}
