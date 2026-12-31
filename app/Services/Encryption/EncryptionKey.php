<?php

declare(strict_types=1);

namespace App\Services\Encryption;

use Illuminate\Support\Str;

class EncryptionKey
{
    /**
     * Default encryption algorithm.
     */
    protected string $algorithm = 'sha256';

    /**
     * Default number of iterations.
     */
    protected int $iterations = 10000;

    /**
     * Default generated key length.
     */
    protected int $length = 32;

    /**
     * Request binary output by default.
     */
    protected bool $binary = true;

    /**
     * Sign the final encryption key with the unique signature.
     */
    protected ?string $signature = null;

    /**
     * Final generated encryption key.
     */
    protected ?string $encryption_key = null;

    /**
     * Create an encryption key from a public key.
     */
    public function __construct(protected string $public_key) {}

    /**
     * Create a random public key.
     */
    public static function makePublicKey(): self
    {
        return new static(Str::random(128));
    }

    /**
     * Create an encryption key from the given public key.
     */
    public static function makeFrom(string $public_key): self
    {
        return new static($public_key);
    }

    /**
     * Use the user's unique signature as a salt when deriving the encryption key.
     *
     * @return $this
     */
    public function sign(?string $signature): self
    {
        return $this->setProperty($signature, 'signature');
    }

    /**
     * Set the algorithm used to generate the encryption key.
     *
     * @return $this
     */
    public function useAlgorithm(string $algorithm): self
    {
        return $this->setProperty($algorithm, 'algorithm');
    }

    /**
     * Set the number of iterations.
     *
     * @return $this
     */
    public function setIterations(int $iterations): self
    {
        return $this->setProperty($iterations, 'iterations');
    }

    /**
     * Set the key length.
     *
     * @return $this
     */
    public function setLength(int $length): self
    {
        return $this->setProperty($length, 'length');
    }

    /**
     * Choose whether to return binary output.
     *
     * @return $this
     */
    public function useBinary(bool $binary = true): self
    {
        return $this->setProperty($binary, 'binary');
    }

    /**
     * Get the public key.
     */
    public function getPublicKey(): string
    {
        return $this->public_key;
    }

    /**
     * Generate the encryption key.
     */
    public function generate(): string
    {
        if (is_null($this->encryption_key)) {
            $this->encryption_key = hash_pbkdf2(
                $this->algorithm,               // hash algorithm
                $this->public_key,              // public key that will be transformed
                $this->signature ?? '',     // salt (user signature)
                $this->iterations,              // Number of iterations; higher values increase key-derivation work.
                $this->length,                  // key length
                $this->binary                   // request binary output
            );
        }

        return $this->encryption_key;
    }

    /**
     * Set a property when its value changes and invalidate the cached key.
     *
     * @return $this
     */
    protected function setProperty(mixed $value, string $property): self
    {
        if ($this->{$property} !== $value) {
            $this->{$property} = $value;
            $this->encryption_key = null;
        }

        return $this;
    }
}
