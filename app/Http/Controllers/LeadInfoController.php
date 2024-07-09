<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeadInfo;
use App\Models\LeadService;



class LeadInfoController extends Controller
{
    
    public function create(){
        return view('lead-info.create');
    }

    public function index()
    {
        $leads = LeadInfo::select('id', 'affiliate', 'cnic', 'phone', 'email', 'business_name')
                         ->orderBy('created_at', 'desc')
                        //  ->limit(5)
                         ->get();
    
        return view('lead-info.index', compact('leads'));
    }

    public function show($id)
    {
        // $lead = LeadInfo::findOrFail($id);
        $lead = LeadInfo::with('services')->findOrFail($id);
    
        return view('lead-info.show', compact('lead'));
    }

    public function destroy($id)
    {
        // Find the lead info by id
        $lead = LeadInfo::findOrFail($id);
        
        // Delete associated lead services
        $lead->services()->delete();
        
        // Delete the lead info
        $lead->delete();
        
        return redirect()->route('Lead-info.index')->with('message', 'Lead info and associated services deleted successfully.');
    }
    
    


    public function store(Request $request)
{
    //     dd($request);
    // Validate the request data (optional, but recommended)
    $validatedData = $request->validate([
        'affiliate' => 'nullable|string',
        'cnic' => 'nullable|string',
        'ntn' => 'nullable|string',
        'phone' => 'nullable|string',
        'email' => 'nullable|string|email',
        'contact_name' => 'nullable|string',
        'iris_username' => 'nullable|string',
        'iris_password' => 'nullable|string',
        'pta_username' => 'nullable|string',
        'pta_password' => 'nullable|string',
        'business_name' => 'nullable|string',
        'business_phone' => 'nullable|string',
        'work_type' => 'nullable|string',
        'secp_username' => 'nullable|string',
        'secp_password' => 'nullable|string',
        'pseb_username' => 'nullable|string',
        'pseb_password' => 'nullable|string',
        'lead_date' => 'nullable|date',
        'lead_source' => 'nullable|string',
        'follow_up_datetime' => 'nullable|date',
        'follow_up_type' => 'nullable|string',
        'retainer_payment' => 'nullable|numeric',
        'payment_date' => 'nullable|date',
        'invoice_date' => 'nullable|date',
        'balance_due' => 'nullable|numeric',
        'balance_due_date' => 'nullable|date',
        'services1' => 'nullable|array',
    ]);

    // Create a new lead info record
    $leadInfo = LeadInfo::create($validatedData);

    // Get the services1 array from the request
    $services = $request->input('service');

    // Iterate over the services array
    foreach ($services as $service) {
        // Use regex to extract the name and amount
        preg_match('/^(.*)\[(\d+)\]$/', $service, $matches);

        if (count($matches) === 3) {
            $serviceName = $matches[1];  // Extracted service name
            $serviceAmount = $matches[2]; // Extracted service amount

            // Create a new lead service record
            LeadService::create([
                'lead_info_id' => $leadInfo->id,
                'name' => $serviceName,
                'amount' => $serviceAmount,
            ]);
        } else {
            // Handle invalid format (optional)
            echo "Invalid format for service: $service<br>";
        }
    }

    // Redirect or return a view (optional)
    return redirect()->route('Lead-info.create')->with('message', 'Lead info and services saved successfully.');
}

}
