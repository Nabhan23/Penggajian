<?php

namespace App\Mail;

use App\Models\SalarySlip;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SalarySlipNotification extends Mailable
{
    use Queueable, SerializesModels;

    public SalarySlip $salarySlip;

    public function __construct(SalarySlip $salarySlip)
    {
        $this->salarySlip = $salarySlip->load(['payroll.employee', 'payroll.department', 'payroll.position', 'payroll.details']);
    }

    public function envelope(): Envelope
    {
        $slip = $this->salarySlip;
        $name = $slip->payroll->employee->full_name ?? 'Karyawan';
        return new Envelope(
            subject: 'Slip Gaji - ' . $name . ' (' . sprintf('%02d', $slip->payroll->month) . '/' . $slip->payroll->year . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.salary-slip',
        );
    }

    public function attachments(): array
    {
        $slip = $this->salarySlip;
        $pdf = Pdf::loadView('salary-slips.pdf', ['salarySlip' => $slip])->setPaper('a4');

        return [
            Attachment::fromData(
                fn() => $pdf->output(),
                'slip-gaji-' . $slip->slip_number . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}
