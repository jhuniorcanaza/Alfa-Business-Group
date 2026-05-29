<?php

namespace App\Jobs;

use App\Models\WhatsappConversation;
use App\Services\WhatsappMessageProcessor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessWhatsappMessage implements ShouldQueue
{
    use Queueable;

    public $tries = 3;
    public $timeout = 30;

    public function __construct(
        private string $phoneNumber,
        private string $messageText,
        private ?string $mediaType = null,
    ) {}

    public function handle(): void
    {
        try {
            $processor = new WhatsappMessageProcessor();
            $result = $processor->processMessage(
                $this->phoneNumber,
                $this->messageText,
                $this->mediaType
            );

            if ($result['success']) {
                Log::channel('whatsapp')->info("Message processed successfully for {$this->phoneNumber}");
            } else {
                Log::channel('whatsapp')->error("Failed to process message for {$this->phoneNumber}");
            }
        } catch (\Exception $e) {
            Log::channel('whatsapp')->error("Job error: {$e->getMessage()}");
            throw $e;
        }
    }
}
