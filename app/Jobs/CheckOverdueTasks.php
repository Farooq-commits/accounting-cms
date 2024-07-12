<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckOverdueTasks implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        // Log::info('CheckOverdueTasks job started.');

        $tasks = Task::where('status', 'Working')->get();
        // $tasks = Task::all(); 


        foreach ($tasks as $task) {

            // $task->status = 'Working';
            // $task->total_time = '9';
            // $task->save();

            if ($task->Start_time) {
                $timeEstimate = Carbon::parse($task->Start_time)->addMinutes($task->time_estimate);
                if (now()->greaterThan($timeEstimate)) {
                    $task->status = 'Over Time';
                    $task->save();
                    Log::info("Task ID {$task->id} marked as Overdue.");
                }
            }

        }

        // Log::info('CheckOverdueTasks job finished.');
    }
}
