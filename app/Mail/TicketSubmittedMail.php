<?php

namespace App\Mail;

use App\Models\Complaint;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $trackingUrl;

    public function __construct(public readonly Complaint $complaint)
    {
        $this->complaint->loadMissing('uppd');
        $this->trackingUrl = route('complaints.index', [
            'tab' => 'cek-tiket',
            'ticket' => $this->complaint->ticket_number,
            'email' => $this->complaint->reporter_email,
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[Bapenda Kalsel] Bukti Tiket Pengaduan {$this->complaint->ticket_number}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-submitted',
        );
    }
}
