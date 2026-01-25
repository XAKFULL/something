<?php

namespace Modules\Auth\Contracts;

interface HasType
{
    public function getType(): string;
}
