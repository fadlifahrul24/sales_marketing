<?php

namespace App\Mail;

use App\Models\Lead; // WAJIB DIIMPORT agar class mengenali model Lead
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewLeadNotification extends Mailable
{
    use Queueable, SerializesModels;

    // Kita buat properti publik agar bisa dibaca di file blade (view)
    public $lead;

    /**
     * Create a new message instance.
     */
    public function __construct(Lead $lead)
    {
        // Menangkap data lead dari Controller
        $this->lead = $lead;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            // Subjek email yang akan muncul di inbox
            subject: '🚀 PROSPEK BARU: ' . $this->lead->client_name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            // Pastikan ini mengarah ke file: resources/views/emails/new_lead.blade.php
            view: 'emails.new_lead',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}