<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Customer;
use App\Models\EmployeeWork;




class EmployeeWorkController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $employee = Employee::all();
    
    
        // Pass the $customers data to the view
        return view('employee/work-details.create', compact('employee'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = EmployeeWork::create($request->all());
        return redirect()->route('employee_work.create')->with('message', 'Record added successfully !!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = EmployeeWork::find($id);
        return view('employee/work-details.edit', compact('data'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
                // Validate the request data
            $request->validate([
                'Date' => 'required',
                'Day' => 'required',
                'Clock_in' => 'required',
                'Clock_out' => 'required',
                'Total_Hours' => 'required',
                // Add validation rules for other fields as needed
            ]);

            // Find the record you want to update
            $employeeWork = EmployeeWork::findOrFail($id);

            // Update the record with the new data
            $employeeWork->update($request->all());

            return redirect()->route('employee.show', $employeeWork->employee_id)
                ->with('message', 'Work details updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
