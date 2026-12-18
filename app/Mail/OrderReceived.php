<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public string $trackingUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'YACHZ — commande '.$this->order->order_number.' enregistrée');
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.orders.received');
    }
}
