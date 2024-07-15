<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\Task;
use App\Mail\TaskOverTime;
use Illuminate\Support\Facades\Mail;
use App\Models\AddTeam_Member;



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

                    $teamMemberID = $task->user_id;
                    $team = AddTeam_Member::findOrFail($teamMemberID);
                    $recipients = ['email@indus-bpo.com', 'notforhome55@gmail.com', 'indusbpo2024@gmail.com'];
                    // Mail::to($recipients)->send(new TaskOverTime($task));

                    
                    $newTaskAlertEnabled = Setting::where('name', 'task_over_time_alert')->value('enabled');

                    if ($newTaskAlertEnabled) {
                        // Send email notification
                        Mail::to($team['Email'])->cc($recipients)->send(new TaskOverTime($task));
                    }

                }
            }

        }

    }
}
