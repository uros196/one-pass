<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use App\Services\Encryption\EncryptionKey;
use Illuminate\Auth\Events\Registered;

class CreateEncryptionKeyListener
{
    /**
     * Create a public key used as part of the encryption key for sensitive data.
     */
    public function handle(Registered $event): void
    {
        /** @var User $user */
        $user = $event->user;

        $user->encryptionKey()->create([
            'public_key' => EncryptionKey::makePublicKey()->getPublicKey()
        ]);
    }
}
