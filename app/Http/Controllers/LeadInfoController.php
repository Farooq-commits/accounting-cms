<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeadInfo;
use App\Models\LeadService;
use App\Mail\LeadStored;
use Illuminate\Support\Facades\Mail;
use App\Models\Setting;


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
        'affiliate' => 'required|string',
        'cnic' => 'nullable|string',
        'ntn' => 'nullable|string',
        'phone' => 'required|string',
        'email' => 'required|string|email',
        'contact_name' => 'required|string',
        'iris_username' => 'required|string',
        'iris_password' => 'required|string',
        'pta_username' => 'required|string',
        'pta_password' => 'required|string',
        'business_name' => 'required|string',
        'business_phone' => 'required|string',
        'work_type' => 'required|string',
        'secp_username' => 'required|string',
        'secp_password' => 'required|string',
        'pseb_username' => 'required|string',
        'pseb_password' => 'required|string',
        'lead_date' => 'required|date',
        'lead_source' => 'required|string',
        'follow_up_datetime' => 'required|date',
        'follow_up_type' => 'required|string',
        'retainer_payment' => 'required|numeric',
        'payment_date' => 'required|date',
        'invoice_date' => 'required|date',
        'balance_due' => 'required|numeric',
        'balance_due_date' => 'required|date',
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

    $recipients = ['email@indus-bpo.com', 'notforhome55@gmail.com', 'indusbpo2024@gmail.com'];

    $newTaskAlertEnabled = Setting::where('name', 'leadInfo_alert')->value('enabled');

    if ($newTaskAlertEnabled) {
        // Send email notification
        Mail::to($recipients)->send(new LeadStored($validatedData));
    }

    // Redirect or return a view (optional)
    return redirect()->route('Lead-info.create')->with('message', 'Lead info and services saved successfully.');
}

}
