<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UnlockAccountAuthorizationRequest;
use App\Http\Requests\Auth\UnlockAccountRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class UnlockAccountController extends Controller
{
    /**
     * Display the account unlock prompt with a password confirmation field.
     */
    public function show(UnlockAccountAuthorizationRequest $request): RedirectResponse|Response
    {
        return !User::isAccountLocked($request->decryptEmail())
            ? redirect()->intended(route('dashboard', absolute: false))
            : Inertia::render('Auth/UnlockAccount', ['hash' => $request->hash]);
    }

    /**
     * Unlock the account.
     */
    public function store(UnlockAccountRequest $request): RedirectResponse
    {
        $request->user()->unlockAccount();

        return redirect()->route('dashboard');
    }
}
