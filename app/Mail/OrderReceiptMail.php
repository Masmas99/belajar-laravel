<?php

namespace App\Mail;

use App\Models\CafeSetting;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public CafeSetting $setting,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Struk Pesanan #{$this->order->order_code} — {$this->setting->cafe_name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-receipt',
        );
    }
}
