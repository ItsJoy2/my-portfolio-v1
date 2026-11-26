<?php

namespace App\Mail;

use App\Models\Conversation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ChatHandoffAlert extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Conversation $conversation,
        public string $transcript,
        public ?string $whatsappUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pending human support: conversation #'.$this->conversation->id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.chat-handoff',
            text: 'emails.chat-handoff-text',
        );
    }
}
