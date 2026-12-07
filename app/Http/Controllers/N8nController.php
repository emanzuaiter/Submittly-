<?php


namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class N8nController extends Controller
{ public function sendToN8n()
    {
        // Data payload to send to n8n
        $payload = [
            'user_id' => 123,
            'action' => 'grade_submitted',
            'course' => 'Math 101',
            'score' => 88,
        ];

        // Send POST request to the webhook URL defined in .env
        $response = Http::withoutVerifying()->post(env('N8N_WEBHOOK_URL'), $payload);

        // Return response message
        return $response->successful()
            ? 'Data successfully sent to n8n'
            : 'Failed to send data. Status: ' . $response->status();
    }



}
