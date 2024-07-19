<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\ProjectPerson;
use App\Models\AddTeam_Member;
use App\Models\TimeSheet;
use App\Mail\TaskStored;
use Illuminate\Support\Facades\Mail;
use App\Models\Setting;


// use App\Models\TestCustomer;





class ProjectManage extends Controller
{
    public function Add(){
        $user = User::all(); 
        return view('projectManagement.addProject', compact('user'));
    }

    
    public function StoreProject(Request $request)
    {
        // Validate incoming request data for project
        $validatedProjectData = $request->validate([
            'project_name' => 'required|string',
            'project_template' => 'required|string',
            'project_type' => 'required|string',
            'phases' => 'required|string',
            'status' => 'required|string',

        ]);

       



        // Create a new project instance
        $project = new Project();

        // Fill the project instance with validated project data
        $project->fill($validatedProjectData);

        // Save the project to the database
        $project->save();

        //* add person 
        // $validatedProjectPersonData = $request->validate([
        //     'add_person' => 'required|exists:users,id',
        //     'role_type' => 'required|string',
        // ]);

        // $projectPerson = new ProjectPerson();
        // $projectPerson->project_id = $project->id;
        // $projectPerson->user_id = $validatedProjectPersonData['add_person'];
        // $projectPerson->role_type = $validatedProjectPersonData['role_type'];
        // $projectPerson->save();




        // Redirect or return a response as needed
        return redirect()
            ->route('Projects.show')
            ->with('message', 'Project created successfully!');
    }

    // delete projects 
    
    public function ProjectDelete(Request $request, $id)
    {
        // Find the task by its ID
        $project = Project::findOrFail($id);

        // Delete the task
        $project->delete(); 

        // Redirect or return a response as needed
        return redirect()->back()->with('message', 'Project deleted successfully!');
    }

    public function EditProject($id)
    {
        // Find the project by its ID
        $project = Project::findOrFail($id);

        // Return the edit view with the project data
        return view('projectManagement.editProject', compact('project'));
    }

    public function UpdateProject(Request $request, $id)
    {
        // Validate incoming request data for project
        $validatedProjectData = $request->validate([
            'project_name' => 'required|string',
            'project_template' => 'required|string',
            'project_type' => 'required|string',
            'phases' => 'required|string',
            'status' => 'required|string',
        ]);

        // Find the project by its ID
        $project = Project::findOrFail($id);

        // Update the project instance with validated project data
        $project->update($validatedProjectData);

        // Redirect to the projects list with a success message
        return redirect()
            ->route('Projects.show')
            ->with('message', 'Project updated successfully!');
    }


    // show projects
    public function Projects()
    {
        $data = Project::all(); 
        return view('projectManagement.projects', compact('data'));
    }



    public function Task(){
        $user = AddTeam_Member::all(); 
        $project = Project::all(); 

        // $test = TestCustomer::all(); 

        

        return view('projectManagement.addTask', compact('user','project'));
    }

    
    public function TaskStore(Request $request)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'task_name' => 'required|string',
            'status' => 'required|string',
            'user_id' => 'required',
            'project_id' => 'required',
            'time_estimate' => 'integer',
            'priority' => 'string',
            'Notes' => 'string',
            'DueDate' => 'required',

            // 'Category' => 'required|string',
            // 'Start_time' => 'required|string',
            // 'End_time' => 'required|string',
        ]);

        // Create a new task instance
        $task = new Task();

        // Fill the task instance with validated data
        $task->fill($validatedData);

        // Associate the task with the project

        // $task->project_id = $id;
        $task->user_id = $request->input('user_id');
        $task->project_id = $request->input('project_id');

        $teamMemberID =  $task->user_id;

        // Save the task to the database
        $task->save();

        $team = AddTeam_Member::findOrFail($teamMemberID);

        $newTaskAlertEnabled = Setting::where('name', 'new_task_alert')->value('enabled');

        if ($newTaskAlertEnabled) {
            // Send email notification
            Mail::to($team['Email'])->send(new TaskStored($task));
        }

        // Mail::to($validatedData['email'])->send(new UserSubmitted($validatedData));


        // Redirect or return a response as needed
        return redirect()
        ->route('Distribution.show')
        ->with('message','Task created successfully!');
    }

    public function TaskEdit($id){

        $task = Task::findOrFail($id);

        if (empty($task->Start_time)) {
            $task->Start_time = now();
            $task->status = 'Working';
            $task->save();
        }


        return view('projectManagement.editTask', compact('task','id'));
    }
    
    public function TaskUpdate(Request $request, $id)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'task_name' => 'required|string',
            'End_time' => 'date|nullable',
            'Start_time' => 'date|nullable',
            'Notes' => 'string|nullable',
            'time_estimate' => 'integer|nullable',
            'status' => 'required|string',
            // 'total_time' => 'required|numeric',
        ]);

        // Find the task by its ID
        $task = Task::findOrFail($id);

        // Update the task with the validated data
        $task->task_name = $validatedData['task_name'];
        $task->End_time = $validatedData['End_time'] ? \Carbon\Carbon::parse($validatedData['End_time'])->toDateTimeString() : null;
        $task->Start_time = $validatedData['Start_time'] ? \Carbon\Carbon::parse($validatedData['Start_time'])->toDateTimeString() : null;
        $task->Notes = $validatedData['Notes'];
        $task->time_estimate = $validatedData['time_estimate'];
        $task->status = $validatedData['status'];
        // $task->total_time = $validatedData['total_time'];


           // Calculate total time spent
        if ($task->Start_time && $task->End_time) {
            $startTime = \Carbon\Carbon::parse($task->Start_time);
            $endTime = \Carbon\Carbon::parse($task->End_time);
            $task->total_time = $startTime->diffInMinutes($endTime); // calculate in minutes
        } else {
            $task->total_time = null;
        }

        // Save the task
    
        // Check if the status is being updated to 'done'
        // $wasTaskDone = $task->status !== 'Done' && $validatedData['status'] === 'Done';
        $wasTaskDone =  $validatedData['status'] == 'Done';
    

        // Update the task with validated data
        $task->save();
        
    
        // If the task status is 'done', create a new timesheet entry
        if ($wasTaskDone) {
            // Calculate hours, login, and logout
            // $hours = $this->calculateHours($task->Start_time, $task->End_time);
            $login = $task->Start_time;
            $logout = $task->End_time;
            // $hours = $task->End_time - $task->Start_time;
            // return "nice 1";
    
            TimeSheet::create([
                'Date' => now()->toDateString(),
                // 'Hours' => $hours,
                'Hours' => $task->total_time,
                'Login' => $login,
                'Logout' => $logout,
                'member_id' => $task->user_id,
            ]);
        }
        // return "nice 2";
    
        // Redirect or return a response as needed
        return redirect()->back()->with('message', 'Task updated successfully!');
    }
    


    protected function calculateHours($startTime, $endTime)
    {
        if (is_numeric($startTime) && is_numeric($endTime)) {
            return max(0, $endTime - $startTime); // Ensure non-negative value
        }
        return 0;
    }

   
        

 
    
    public function Tracking(){

        $pending = Task::where('status', 'Pending')
        // ->whereBetween('Date', [$dateFrom, $dateTo])
        ->get();
        $working = Task::whereIn('status', ['Working', 'Time Out'] )->get();
       



        return view('projectManagement.tracking', compact('pending','working'));
    }

    public function TaskDelete(Request $request, $id)
    {
        // Find the task by its ID
        $task = Task::findOrFail($id);

        // Delete the task
        $task->delete();

        // Redirect or return a response as needed
        return redirect()->back()->with('message', 'Task deleted successfully!');
    }
    
    public function ProjectsPage($id){

        $data = Project::findOrFail($id);
        $task = Task::where('project_id', $id)->get();

        $pending = $task->where('status', 'Pending');
        $working = $task->whereIn('status',['Working', 'Time Out'] );
        $done = $task->whereIn('status', ['Done', "Can't do"]);
     



        return view('projectManagement.projectPage', compact('data','id','pending','working','done'));
    }
    
    public function TaskDetails($taskId){

        // $taskDetails = Task::findOrFail($taskId)->get();
        $taskDetails = Task::where('id', $taskId)->get();


        // Construct the response string
        $response = '';
        foreach ($taskDetails as $task) {
            $response .= "Task Title: $task->task_name <br/>";
            $response .= "Due Date: $task->due_date<br/>";
            $response .= "Short Detail: $task->short_detail<br/>";
            $response .= "Long Detail: $task->long_detail<br/>";
            $response .= "Time Estimate: $task->time_estimate<br/>";
            $response .= "Priority Level: $task->priority_level<br/>";
            $response .= "Status: $task->status<br/>";
            $user = $task->user;
            $response .= "Assign To: $user->name  <br/>";

            // Add more details if needed
            $response .= "<br/>"; // Add a new line between each task
        }
    
        return $response;
    
    }

    //* new project manage 
    
    public function Distribution()
    {
        $data = Task::all(); 
        return view('projectManagement.distribution', compact('data'));
    }
    
    // task history done // Ali start
    public function TaskHistorys()
    {
        $data = Task::where('status', 'Done')->get(); 
        
       

        return view('projectManagement.distributionDone', compact('data'));
    }
// task history done // Ali end

    
    public function TaskSheet($id)
    {
        // $task = Task::where('user_id', $id)->get();
        // $item = Task::whereIn('status', ['Pending', 'Working'])
        // ->orderBy('created_at', 'asc')
        // ->first();

        // $item = Task::where('user_id', $id)
        // ->whereIn('status', ['Pending', 'Working'])
        // ->orderBy('created_at', 'asc')
        // ->first();
        
        $item = Task::where('user_id', $id)
        ->whereIn('status', ['Pending', 'Working','Time Out'])
        ->orderBy('priority', 'desc')
        ->orderBy('created_at', 'asc')
        ->first();

        return view('projectManagement.individualTask', compact('item'));
    }
    
    public function TaskHistory($id)
    {
        $task = Task::where('user_id', $id)->get();
        $data = $task->whereIn('status', ['Done', "Can't do"]);


        return view('projectManagement.histroyTask', compact('data'));
    }

    
    public function TaskView($id)
    {
  
        $data = Task::findOrFail($id);

        return view('projectManagement.taskShow', compact('data'));
    }

}
