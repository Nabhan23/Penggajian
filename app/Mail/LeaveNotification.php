<?php

namespace App\Mail;

use App\Models\Leave;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeaveNotification extends Mailable
{
    use Queueable, SerializesModels;

    public Leave $leave;

    public function __construct(Leave $leave)
    {
        $this->leave = $leave->load(['employee']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pengajuan Cuti Baru - ' . ($this->leave->employee->full_name ?? 'Karyawan'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.leave-notification',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
