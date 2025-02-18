<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class SubscriptionMail extends Mailable
{
    use Queueable, SerializesModels;
    public $message;

   /**
     * Create a new message instance.
     */
    public function __construct($message)
    {
        $this->message = $message;
    }
    public function build()
    {
        return $this
            ->from(new Address('admin@decaura.com', 'Decaura'))
            ->subject('Subscription Alert')
            ->html("
                <p>Hello,</p>
                <strong>{$this->message}</strong>
                <p>Thank you for registering!</p>
            ");
    }


}
