<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ItemLeftBehindMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $ownerName;
    public string $lockerId;
    public string $rfidUid;
    public float $weight;
    public string $sessionTime;

    public function __construct(string $ownerName, string $lockerId, string $rfidUid, float $weight, string $sessionTime)
    {
        $this->ownerName = $ownerName;
        $this->lockerId = $lockerId;
        $this->rfidUid = $rfidUid;
        $this->weight = $weight;
        $this->sessionTime = $sessionTime;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '⚠️ Barang Anda Tertinggal di Loker - Titip.In',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.item-left-behind',
        );
    }
}
