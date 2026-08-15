<?php

namespace App\Notifications;

use App\Mail\MaintenanceWarningMail;
use App\Models\MaintenanceSchedule;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MaintenanceWarningNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly MaintenanceSchedule $schedule) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $asset = $this->schedule->asset;
        return (new MailMessage)
            ->subject('[TASPEN] Peringatan Jadwal Pemeliharaan Aset: ' . $asset->name)
            ->greeting('Yth. ' . $notifiable->name)
            ->line('Aset berikut mendekati jadwal pemeliharaan:')
            ->line('**Aset:** ' . $asset->name . ' (' . $asset->asset_code . ')')
            ->line('**Kategori:** ' . $asset->category->name)
            ->when($this->schedule->next_service_date,
                fn($m) => $m->line('**Jadwal Service:** ' . $this->schedule->next_service_date->format('d/m/Y'))
            )
            ->action('Lihat Detail Aset', url('/assets/' . $asset->id))
            ->line('Segera lakukan tindakan pemeliharaan yang diperlukan.');
    }

    public function toDatabase(object $notifiable): array
    {
        $asset = $this->schedule->asset;
        return [
            'type'    => 'maintenance_warning',
            'asset_id'   => $asset->id,
            'asset_name' => $asset->name,
            'asset_code' => $asset->asset_code,
            'schedule_type' => $this->schedule->schedule_type,
            'next_service_date' => $this->schedule->next_service_date?->toDateString(),
            'next_service_km'   => $this->schedule->next_service_km,
            'message' => 'Aset ' . $asset->name . ' mendekati jadwal pemeliharaan.',
        ];
    }
}
