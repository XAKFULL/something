<?php

namespace Modules\Auth\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Http\Resources\Admin\AdminResource;
use Modules\Auth\Http\Resources\User\UserResource;

/**
 * @OA\Schema(
 *     schema="TokenResource",
 *     type="object",
 *
 *     @OA\Property(property="access_token", type="string", example="1|abcdefghijklmnopqrstuvwxyz"),
 *     @OA\Property(property="token_type", type="string", example="Bearer"),
 *     @OA\Property(property="expires_in", type="integer", example=1200),
 *     @OA\Property(property="user", ref="#/components/schemas/UserResource")
 * )
 */
class TokenResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'access_token' => $this->access_token,
            'token_type' => 'Bearer',
            'expires_in' => $this->expires_in,
            'user' => match ($this->user->getType()) {
                'admin' => new AdminResource($this->user),
                'user' => new UserResource($this->user),
                default => $this->user
            },
        ];
    }
}
