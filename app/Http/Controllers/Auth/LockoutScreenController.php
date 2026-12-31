<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LockoutScreenController extends Controller
{
    /**
     * Display the account lockout screen.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        // Reset the last password confirmation timestamp.
        $request->session()->put('auth.password_confirmed_at', 0);

        // Remember the previous URL so the user can return to it after confirming the password.
        redirect()->setIntendedUrl(url()->previous());

        return redirect()->route('password.confirm');
    }
}
