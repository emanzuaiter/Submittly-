<?php

namespace App\Console\Commands;

use App\Models\Assignment;
use Illuminate\Console\Command;
use App\Jobs\SendAssignmentToAI;

class CheckAssignmentsDue extends Command
{
    protected $signature = 'app:check-assignments-due';
    protected $description = 'Check and queue assignments for AI grading.';

    public function handle()
    {
        $assignments = Assignment::where('is_ai', 1)
            ->where('due_date', '<=', now())
            ->whereNull('auto_grading_triggered_at')
            ->get();

        if ($assignments->isEmpty()) {
            $this->info("No assignments to send.");
            return;
        }

        foreach ($assignments as $assignment) {
            SendAssignmentToAI::dispatch($assignment->id);

            $assignment->update([
                'auto_grading_triggered_at' => now(),
            ]);

            $this->info("Queued assignment #{$assignment->id} for AI grading.");
        }
    }
}
