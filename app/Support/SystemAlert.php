<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Facades\Session;

class SystemAlert implements Arrayable
{
    /**
     * Create a system alert.
     */
    public function __construct(protected string $status = 'info', protected ?string $message = null) {}

    /**
     * Create a success alert with the given message.
     */
    public static function success(string $message): self
    {
        return new self('success', $message);
    }

    /**
     * Create an error alert with the given message.
     */
    public static function error(string $message): self
    {
        return new self('danger', $message);
    }

    /**
     * Create a warning alert with the given message.
     */
    public static function warning(string $message): self
    {
        return new self('warning', $message);
    }

    /**
     * Create an info alert with the given message.
     */
    public static function info(string $message): self
    {
        return new self('info', $message);
    }

    /**
     * Set the alert status.
     *
     * @return $this
     */
    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }

    /**
     * Set the alert message.
     *
     * @return $this
     */
    public function setMessage(string $message): self
    {
        $this->message = $message;
        return $this;
    }

    /**
     * Get the alert configuration.
     */
    public function getAlert(): array
    {
        return [
            'status'  => $this->status,
            'message' => $this->message,
        ];
    }

    /**
     * Flash the alert message to the session.
     */
    public function toSession(): void
    {
        foreach ($this->toArray() as $key => $value) {
            Session::flash($key, $value);
        }
    }

    /**
     * Get the instance as an array.
     */
    public function toArray(): array
    {
        return ['system_alert' => $this->getAlert()];
    }

    /**
     * Read the alert message from the session.
     */
    public static function read(): array
    {
        return [
            'status'  => fn () => session()->get('system_alert.status'),
            'message' => fn () => session()->get('system_alert.message'),
        ];
    }
}
