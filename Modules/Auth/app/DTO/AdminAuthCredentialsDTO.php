<?php

namespace Modules\Auth\DTO;

class AdminAuthCredentialsDTO
{
public function __construct(
public readonly string $email,
public readonly string $password,
public readonly bool $remember = false
) {}
}

// app/DTOs/Admin/AuthCredentialsDTO.php (идентичная структура)
