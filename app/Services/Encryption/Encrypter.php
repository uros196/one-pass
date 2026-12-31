<?php

declare(strict_types=1);

namespace App\Services\Encryption;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Encryption\Encrypter as BaseEncrypter;

class Encrypter extends BaseEncrypter
{
    /**
     * Check whether the data can be decrypted.
     */
    public function canDecrypt(string $data): bool
    {
        try {
            $this->decrypt($data);
            return true;
        } catch (DecryptException $e) {
            return false;
        }
    }
}
