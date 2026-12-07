<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendAssignmentToAI implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $assignmentId;

    public function __construct(int $assignmentId)
    {
        $this->assignmentId = $assignmentId;
    }

    public function handle()
    {
        $webhookUrl = config('services.n8n.auto_grading_webhook');

     $response = Http::withOptions([
    'verify' => false,
])->post($webhookUrl, [
    'assignment_id' => $this->assignmentId,
]);
        if ($response->successful()) {
            Log::info("Sent assignment {$this->assignmentId} to n8n webhook.");
        } else {
            Log::error("Failed sending assignment {$this->assignmentId} to n8n", [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }
    }
}
