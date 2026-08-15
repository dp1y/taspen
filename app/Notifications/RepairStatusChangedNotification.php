<?php

namespace App\Notifications;

use App\Models\RepairRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RepairStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly RepairRequest $request,
        public readonly string $message
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('[TASPEN] Update Permintaan Perbaikan: ' . $this->request->request_code)
            ->greeting('Yth. ' . $notifiable->name)
            ->line('Permintaan perbaikan Anda ' . $this->message . '.')
            ->line('**Kode:** ' . $this->request->request_code)
            ->line('**Aset:** ' . $this->request->asset->name)
            ->line('**Status:** ' . $this->request->status)
            ->action('Lihat Permintaan', url('/repairs/' . $this->request->id));
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'         => 'repair_status_changed',
            'request_id'   => $this->request->id,
            'request_code' => $this->request->request_code,
            'asset_name'   => $this->request->asset->name,
            'status'       => $this->request->status,
            'message'      => 'Permintaan ' . $this->request->request_code . ' ' . $this->message . '.',
        ];
    }
}
