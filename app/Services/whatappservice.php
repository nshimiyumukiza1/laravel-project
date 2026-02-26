<?php

namespace App\Services;

use Twilio\Rest\Client;

class WhatsappService
{
    protected $twilio;

    public function __construct()
    {
        $this->twilio = new Client(
            env('TWILIO_SID'),
            env('TWILIO_AUTH_TOKEN')
        );
    }

    public function sendMessage($to, $message)
    {
        $from = env('TWILIO_WHATSAPP_NUMBER');

        $this->twilio->messages->create($to, [
            'from' => $from,
            'body' => $message
        ]);
    }
}