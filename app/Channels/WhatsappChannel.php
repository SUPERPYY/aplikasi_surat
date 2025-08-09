<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappChannel
{
    public function send($notifiable, Notification $notification)
    {
        if (!method_exists($notification, 'toWhatsapp')) {
            Log::warning('Notification class tidak memiliki method toWhatsapp.');
            return;
        }

        $message = $notification->toWhatsapp($notifiable);
        $number = $notifiable->routeNotificationFor('whatsapp');

        if (!$number) {
            Log::error('Nomor WhatsApp tidak ditemukan untuk notifiable ID: ' . ($notifiable->id ?? 'unknown'));
            return;
        }

        try {
            $response = Http::post('http://localhost:3000/send-message', [
                'number'  => $number,
                'message' => $message,
            ]);

            Log::info("WA terkirim ke {$number} | Status: " . $response->status());
        } catch (\Exception $e) {
            Log::error("Gagal mengirim WA ke {$number} | Error: " . $e->getMessage());
        }
    }
}
