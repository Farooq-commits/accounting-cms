<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimeSheet;
use App\Models\AddTeam_Member;




class TimeSheetController extends Controller
{
    public function TimeSheet($id){
        
        // $data = TimeSheet::all(); 
        $data = TimeSheet::where('member_id', $id)->get();
        $member = AddTeam_Member::findOrFail($id);

        return view('projectManagement/timeSheet.show', compact('id','data','member'));
    }

    public function TimeSheet2($id){
        
        // $data = TimeSheet::all(); 
        $data = TimeSheet::where('member_id', $id)->get();
        $member = AddTeam_Member::findOrFail($id);

        return view('projectManagement/timeSheet.show2', compact('id','data','member'));
    }
    
    public function TimeSheetAdd($id){
        return view('projectManagement/timeSheet.add', compact('id'));
    }
    
    public function TimeSheetStore(Request $request, $id)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'Login' => 'required|',
            'Logout' => 'required|',
            'Date' => 'required|date',
            'Hours' => 'required|',
        ]);

        // Create a new time sheet instance
        $timeSheet = new TimeSheet();

        // Fill the time sheet instance with validated data
        $timeSheet->fill($validatedData);

        $timeSheet->Login = $validatedData['Login'] ? \Carbon\Carbon::parse($validatedData['Login'])->toDateTimeString() : null;
        $timeSheet->Logout = $validatedData['Logout'] ? \Carbon\Carbon::parse($validatedData['Logout'])->toDateTimeString() : null;

        // Assign the member ID
        $timeSheet->member_id = $id;

        // Save the time sheet to the database
        $timeSheet->save();

        // Redirect or return a response as needed
        return redirect()
        ->route('TimeSheet.Show', $id)
        ->with('message', 'Time sheet added successfully!');
    }

    
    public function TimeSheetDelete($id){
        $sheet = TimeSheet::findOrFail($id);

        // Delete the task
        $sheet->delete(); 

        // Redirect or return a response as needed
        return redirect()->back()->with('message', 'Deleted successfully!');
    }

    public function TimeSheetEdit($id){
        $sheet = TimeSheet::findOrFail($id);
        
        return view('projectManagement/timeSheet.edit', compact('sheet'));
    }
    
    public function TimeSheetUpdate(Request $request, $id){
        // Find the existing time sheet record
        $updateRecord = TimeSheet::findOrFail($id);
    
        // Validate incoming request data
        $validatedData = $request->validate([
            'Login' => 'required|',
            'Logout' => 'required|',
            'Date' => 'required|date',
            'Hours' => 'required|',
        ]);

        $updateRecord->fill($validatedData);

        $updateRecord->Login = $validatedData['Login'] ? \Carbon\Carbon::parse($validatedData['Login'])->toDateTimeString() : null;
        $updateRecord->Logout = $validatedData['Logout'] ? \Carbon\Carbon::parse($validatedData['Logout'])->toDateTimeString() : null;

        // Assign the member ID
    
        // Update the fields of the existing time sheet record
        $updateRecord->update();
    
        // Redirect or return a response as needed
        return redirect()
            ->route('TimeSheet.Show', 1)
            ->with('message', 'Time sheet updated successfully!');
    }
    

    public function MasterTimeSheet(){
        $data = TimeSheet::all(); 
        // $member = AddTeam_Member::findOrFail();

        return view('projectManagement/timeSheet.MasterTimeSheet', compact('data'));
    }


}
