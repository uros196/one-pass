<?php

declare(strict_types=1);

namespace App\Casts;

use App\Services\Encryption\Encrypter;
use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Concerns\HasAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * @template TGet
 * @template TSet
 */
class BasicEncryption implements Castable
{
    /**
     * Create the caster for this target.
     */
    public static function castUsing(array $arguments): CastsAttributes
    {
        return new class($arguments) implements CastsAttributes
        {
            use HasAttributes;

            public function __construct(protected array $arguments) {}

            /**
             * Cast the given value.
             */
            public function get(Model $model, string $key, mixed $value, array $attributes): mixed
            {
                return !is_null($value)
                    ? $this->cast($key, $this->encrypter()->decrypt($value))
                    : null;
            }

            /**
             * Prepare the given value for storage.
             */
            public function set(Model $model, string $key, mixed $value, array $attributes): mixed
            {
                return !is_null($value)
                    ? $this->encrypter()->encrypt($value)
                    : null;
            }

            /**
             * Get the encrypter object.
             */
            protected function encrypter(): Encrypter
            {
                return app('basic-encrypter');
            }

            /**
             * Apply the requested cast to the value.
             */
            protected function cast(string $key, mixed $value): mixed
            {
                // Set the requested casts so HasAttributes can use them.
                $this->casts = $this->ensureCastsAreStringValues(array_merge(
                    $this->casts, [$key => head($this->arguments)]
                ));

                return !empty($this->arguments)
                    ? $this->castAttribute($key, $value)
                    : $value;
            }

            /**
             * This method is taken from the model so HasAttributes can use it.
             */
            public function getIncrementing(): bool
            {
                return false;
            }
        };
    }

    /**
     * To cast an encrypted value after decryption, pass the desired cast to this method.
     *
     * The syntax matches model casts, such as date:Y-d-m.
     * You can pass a Laravel cast or a custom cast class.
     *
     * The cast is applied after decryption.
     */
    public static function after(string $cast): string
    {
        return static::class .':'. $cast;
    }
}
