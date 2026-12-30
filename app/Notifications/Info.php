<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class Info extends Notification
{
    public function __construct(private string $pesan) {}

    public function via($penerima): array
    {
        return ['database'];
    }

    public function toArray($penerima): array
    {
        return ['pesan' => $this->pesan];
    }
}
