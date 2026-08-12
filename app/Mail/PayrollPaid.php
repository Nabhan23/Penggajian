<?php

namespace App\Mail;

use App\Models\Payroll;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PayrollPaid extends Mailable
{
    use Queueable, SerializesModels;

    public Payroll $payroll;

    public function __construct(Payroll $payroll)
    {
        $this->payroll = $payroll->load(['employee', 'department', 'position']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Slip Gaji - ' . $this->payroll->employee->full_name . ' (' . sprintf('%02d', $this->payroll->month) . '/' . $this->payroll->year . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payroll-paid',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
