<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\Encryption\Challenge\ChallengeSignature;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyEncryptionTokenMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Validate the encryption token and decrypt the challenge signature.
        app(ChallengeSignature::class)->decrypt();

        // Regenerate the encryption token's foreign key after validation succeeds.
        $request->user()->regenerateTokenForeignKey();

        return $next($request);
    }
}
