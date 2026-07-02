<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $webhook_url;
    protected $payload;
    protected $token;
    protected $add_sleep = false;
    public $timeout = 6000;
    public $tries = 5;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($webhook_url, $payload, $token, $add_sleep)
    {
        $this->webhook_url = $webhook_url;
        $this->payload = $payload;
        $this->token = $token;
        $this->add_sleep = $add_sleep;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            Log::info("Webhook calling: " . $this->webhook_url);
            $response = Http::withToken($this->token)->post($this->webhook_url, $this->payload);

            $this->delete();
        } catch (\Exception $e) {
            Log::error("Failed to send webhook: " . $e->getMessage());
            // Re-throw the exception if you want to retry the job
            throw $e;
        }

    }
}
