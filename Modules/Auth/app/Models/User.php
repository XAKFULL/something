<?php

namespace Modules\Auth\Models;

class User extends BaseUser
{
    public function getType(): string
    {
        return 'user';
    }
}
