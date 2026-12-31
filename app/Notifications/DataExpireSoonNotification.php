<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Contracts\SensitiveData\ExpirableDataContract;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;

class DataExpireSoonNotification extends Notification
{
    use Queueable;

    /**
     * Create a notification for expiring data.
     */
    public function __construct(protected ExpirableDataContract $model) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(User $user): MailMessage
    {
        // TODO: Improve the notification's appearance.

        $provider = $this->model->expireNotificationDataProvider();
        $days = (int) ceil(now()->diffInDays($this->expirationDate()));

        return (new MailMessage)
            ->subject('Document expiration notification')
            ->line("You document '". $provider->name() ."' is about to expire for $days days.")
            ->action('See the document', $provider->link());
    }

    /**
     * Get the expiration date.
     */
    protected function expirationDate(): Carbon
    {
        return $this->model->dataConnection->dataExpirationDate->expires_at;
    }
}
