<?php

namespace App\Jobs;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendTelegramNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $message
    ) {
        //
    }

    public function handle(): void
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        $response = Http::post(
            "https://api.telegram.org/bot{$token}/sendMessage",
            [
                'chat_id' => $chatId,
                'text' => $this->message,
            ]
        );

        if (!$response->successful() || !$response->json('ok')) {
            Log::error('Telegram notification failed', [
                'response' => $response->body(),
            ]);

            $response->throw();
        }

        Log::info('Telegram notification sent successfully');
    }
}
