<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\Task;


class taskTimeCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:task-time-check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check the task time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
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

    }
}
