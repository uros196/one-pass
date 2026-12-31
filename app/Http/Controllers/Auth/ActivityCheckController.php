<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\PasswordService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;

class ActivityCheckController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     *
     * @return \Illuminate\Routing\Controllers\Middleware[]
     */
    public static function middleware(): array
    {
        return [
            'throttle:10,1'
        ];
    }

    /**
     * Check when the user last confirmed their password and request confirmation if needed.
     */
    public function __invoke(Request $request): JsonResponse
    {
        // Redirect to login if the session has expired.
        if (!Auth::guard()->check()) {
            return $this->intended(route('login'));
        }

        // Request password confirmation when the previous confirmation has expired.
        if (app(PasswordService::class)->shouldConfirm($request)) {
            return $this->intended(route('password.confirm'));
        }

        // Return an empty response with status code 200.
        return response()->json();
    }

    /**
     * Remember the intended URL and create a JSON response.
     */
    protected function intended(string $redirect): JsonResponse
    {
        // Use the guest function to remember the intended URL for redirection after password confirmation or login.
        redirect()->guest($redirect);

        return response()->json(compact('redirect'), 401);
    }
}
