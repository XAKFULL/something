<?php

namespace Modules\Auth\Http\Resources\Admin;

use Modules\Auth\Http\Resources\BaseUserResource;

/**
 * @OA\Schema(
 *     schema="AdminResource",
 *     type="object",
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="login", type="string", example="superadmin"),
 *     @OA\Property(property="email", type="string", format="email", example="admin@example.com"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2024-01-26T10:00:00.000000Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2024-01-26T10:00:00.000000Z")
 * )
 */
class AdminResource extends BaseUserResource
{
    public function toArray($request): array
    {
        return array_merge(parent::toArray($request), [
            'login' => $this->login,
        ]);
    }
}
