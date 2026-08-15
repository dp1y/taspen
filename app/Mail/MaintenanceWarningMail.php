<?php

namespace App\Mail;

use App\Models\MaintenanceSchedule;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MaintenanceWarningMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly MaintenanceSchedule $schedule) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[TASPEN] Peringatan Jadwal Pemeliharaan - ' . $this->schedule->asset->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.maintenance-warning',
        );
    }
}
