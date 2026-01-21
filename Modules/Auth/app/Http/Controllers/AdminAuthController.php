<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Modules\Auth\DTO\AdminAuthCredentialsDTO;
use Modules\Auth\Http\Requests\AdminLoginRequest;
use Modules\Auth\Repositories\AdminRepository;

class AdminAuthController
{
public function __construct(
private readonly AdminRepository $adminRepository
) {}

public function showLoginForm(): View
{
return view('auth::frontend.login');
}

public function login(LoginRequest $request): RedirectResponse
{
$dto = new AuthCredentialsDTO(
$request->email,
$request->password,
$request->boolean('remember')
);

$user = $this->userRepository->findByEmail($dto->email);

if (!$user || !password_verify($dto->password, $user->password)) {
return back()->withErrors(['email' => 'Invalid credentials']);
}

auth()->guard('frontend')->login($user, $dto->remember);
session()->put('expires_at', now()->addMinutes(config('auth.session.frontend')));

return redirect()->intended('/dashboard');
}

public function logout(): RedirectResponse
{
auth()->guard('frontend')->logout();
session()->invalidate();
return redirect('/login');
}
}

// Контроллер для админки (Admin\AuthController) - аналогичный с заменой guard и редиректов
