<?php

namespace App\Http\Controllers;
use App\Models\Driver;
use App\Models\Customer;
use App\Models\DriverDetail;


use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
{
    $drivers = DriverDetail::all();
    $driverDetail = DriverDetail::all();

    return view('drivers.index', compact('drivers','driverDetail'));
}

public function create()
{
    
    $customers = Customer::all();
    return view('drivers.create', compact('customers'));
}

public function store(Request $request)
{
        //    dd($request);

    $validatedData = $request->validate([
        'driver_name' => 'required|string',
        'relationship' => 'required|string',
        'f_name' => 'required|string',
        'm_name' => 'nullable|string',
        'l_name' => 'required|string',
        'email' => 'nullable|email',
        'phone' => 'nullable|string',
        'gender' => 'nullable|string',
        'dob' => 'nullable|date',
        'ss_no' => 'nullable|string',
        'id_no' => 'nullable|string',
        'id_type' => 'nullable|string',
        'employer_or_bsn_name' => 'nullable|string',
        'bsn_or_work_phone' => 'nullable|string',
        'ein' => 'nullable|string',
        'bsn_work_phone' => 'nullable|string',
        'customer_id' => 'required', 
    ]);

    DriverDetail::create($validatedData);

    return redirect()->route('drivers.index')->with('message', 'Driver added successfully');
}

public function show($id)
{
    $driver = DriverDetail::findOrFail($id);
    return view('drivers.show', compact('driver'));
}

public function edit($id)
{
    $driver = Driver::findOrFail($id);
    return view('drivers.edit', compact('driver',));
}

public function update(Request $request, $id)
{
    // Validate and update the driver record
    $validatedData = $request->validate([
        'f_name' => 'required|string|max:255',
        'm_name' => 'nullable|string|max:255',
        'l_name' => 'nullable|string|max:255',
        'dob' => 'nullable|date',
        'lic' => 'nullable|string|max:255',
        'status' => 'nullable|string|max:255',
        'state' => 'nullable|string|max:255',
    ]);

    $driver = Driver::findOrFail($id);
    $driver->update($validatedData);

    return redirect()->route('drivers.index')->with('success', 'Driver updated successfully');
}

public function destroy($id)
{
    $driver = DriverDetail::findOrFail($id);
    $driver->delete();
    return redirect()->route('drivers.index')->with('success', 'Driver deleted successfully');
}

}
