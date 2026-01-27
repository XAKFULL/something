<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Auth\Services\UserAuthService;

/**
 * @group Users
 */
class UserAuthController extends Controller
{
    public function __construct(
        protected UserAuthService $authService,
    ) {}
}
