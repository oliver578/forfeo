<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GiftCardMail extends Mailable
{
    use Queueable, SerializesModels;

    public $giftData;
    public $imagePath;

    public function __construct($giftData, $imagePath)
    {
        $this->giftData = $giftData;
        $this->imagePath = $imagePath;
    }

    public function build()
    {
        return $this->subject('🎁 Votre Forfait Cadeau')
                    ->view('emails.giftcard')
                    ->with('data', $this->giftData)
                    ->attach($this->imagePath, [
                        'as' => 'forfait-cadeau.png',
                        'mime' => 'image/png',
                    ]);
    }
}