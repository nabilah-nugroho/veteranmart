<?php

namespace App\Notifications;

use DateTimeInterface;
use Illuminate\Notifications\Notification;

class MarketplaceNotification extends Notification
{
    public function __construct(
        private readonly string $type,
        private readonly string $message,
        private readonly string $url,
        private readonly ?int $messageId = null,
        private readonly ?DateTimeInterface $readAt = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function databaseType(object $notifiable): string
    {
        return $this->type;
    }

    public function initialDatabaseReadAtValue(object $notifiable): ?DateTimeInterface
    {
        return $this->readAt;
    }

    public function toDatabase(object $notifiable): array
    {
        $data = ['message' => $this->message, 'url' => $this->url];

        if ($this->messageId !== null) {
            $data['message_id'] = $this->messageId;
        }

        return $data;
    }
}
