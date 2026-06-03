<?php

namespace App\Jobs;

use App\Models\CommunicationMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

class SendInventoryNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $subject,
        public string $body,
        public array $payload = [],
    ) {
    }

    public function handle(): void
    {
        $message = CommunicationMessage::query()->create([
            'channel' => config('services.notification_webhook_url') ? 'webhook' : 'log',
            'subject' => $this->subject,
            'body' => $this->body,
            'status' => 'queued',
            'payload' => $this->payload,
        ]);

        $webhookUrl = config('services.notification_webhook_url');

        if (! $webhookUrl) {
            logger()->info($this->subject, ['body' => $this->body, 'payload' => $this->payload]);
            $message->update(['status' => 'sent', 'sent_at' => now()]);

            return;
        }

        $response = Http::timeout(8)->post($webhookUrl, [
            'subject' => $this->subject,
            'body' => $this->body,
            'payload' => $this->payload,
        ]);

        $message->update([
            'status' => $response->successful() ? 'sent' : 'failed',
            'sent_at' => $response->successful() ? now() : null,
            'payload' => $this->payload + ['webhook_status' => $response->status()],
        ]);
    }
}
