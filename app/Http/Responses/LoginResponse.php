<?php

namespace App\Http\Responses;

use App\Models\User;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): Response
    {
        $user = $request->user();

        $defaultRedirect = ($user instanceof User && $user->isApplicant())
            ? route('pelamar.dashboard', absolute: false)
            : route('dashboard', absolute: false);

        return redirect()->intended($defaultRedirect);
    }
}
