<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\LienInfo;
use App\Models\InsuredItem;
use App\Models\DriverDetail;
use Illuminate\Http\Request;
use App\Models\PaymentDetail;
use App\Models\DatesAndAmount;
use App\Models\MailingAddress;
use App\Models\PhysicalAddress;
use App\Models\PremiumCalculation;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerOtherDetail;
use App\Models\Notes;
use App\Models\Employee;
use Excel;
use App\Exports\CustomerExport;
use App\Imports\CustomerImport;

// for new
use App\Models\CustomerProduct;
use App\Models\CustomerVehicle;
use App\Models\CustomerProperty;
use App\Models\CustomerDriver;
use App\Models\CustomerNotes;
use App\Models\CustomerReminder;






use App\Models\WorkBussinessAddress;
use App\Http\Requests\CustomerFormRequest;
use App\Models\CustomerRecord;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

   

    public function index(Request $request)
    {
        $search = $request->input('search');
    
        $query = Customer::orderBy('cus_id', 'DESC');
    
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('account_name', 'like', '%' . $search . '%');
                //   ->orWhere('email', 'like', '%' . $search . '%')
                //   ->orWhere('ssn', 'like', '%' . $search . '%')
                //   ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }
    
        $data = $query->get();
    
        return view('customer.index', compact('data'));
    }

    public function paymentShow($id){
        return view('customer.payment-add');
    }

    // for new cstomer form
    public function newcustomer(){
        $employee = Employee::all();
        return view('customer.new_create',compact('employee'));
    }

    public function newShow($id){
        $employee = Employee::all();

        $customer = Customer::findOrFail($id);
        $address = PhysicalAddress::where('customer_id',$id)->get();
        $product = CustomerProduct::where('customer_id',$id)->get();
        $vechile = CustomerVehicle::where('customer_id',$id)->get();
        $property = CustomerProperty::where('customer_id',$id)->get();
        $driver = CustomerDriver::where('customer_id',$id)->get();
        $notes = CustomerNotes::where('customer_id',$id)->get();
        $reminders = CustomerReminder::where('customer_id',$id)->get();

        // print_r($address->all());
        // die;
        $records = CustomerRecord::where('customer_id', $id)
        ->orderBy('created_at', 'desc') // Order by created_at in descending order
        ->get();

        return view('customer.new_show',compact('employee','customer','address','product','vechile','property','driver','notes','reminders','records'));
    }

      // notes add  
      public function notesAdd($id){
        return view('customer/customer-all-update.notes-add',compact('id'));
    }
       // notes store  
       public function notesStore(Request $request){
             // Validate the request data
             $validatedData = $request->validate([
                'date' => 'required',
                'details' => 'required',
                'customer_id' => 'required',
            ]);
            $data = CustomerNotes::create($validatedData);
        return redirect()->route('new-show', $data->customer_id)->with('message', 'Note added successfully');
    }

    // notes edit update 
    public function notesEdit($id){
        $notes = CustomerNotes::find($id);
        return view('customer/customer-all-update.notes', compact('notes'));
    }

    public function notesUpdate(Request $request, $id){
        // Validate the request
        $validatedData = $request->validate([
            'Reminder_date' => 'required|date',
            'Reminder_Details' => 'required|string',
        ]);
    
        // Find the note by ID
        $note = CustomerNotes::find($id);
    
        // Update the note with the validated data
        $note->update([
            'date' => $validatedData['Reminder_date'],
            'details' => $validatedData['Reminder_Details'],
        ]);
    
        // Redirect back or to a specific route after the update
        return redirect()->route('new-show', $note->customer_id)->with('message', 'Note updated successfully');
    }


      // reminder add  
      public function reminderAdd($id){
        return view('customer/customer-all-update.reminder-add',compact('id'));
    }
       // reminder store  
       public function reminderStore(Request $request){
             // Validate the request data
             $validatedData = $request->validate([
                'date' => 'required',
                'details' => 'required',
                'customer_id' => 'required',
            ]);
            $data = CustomerReminder::create($validatedData);
        return redirect()->route('new-show', $data->customer_id)->with('message', 'Reminder added successfully');
    }

    // for reminder update 
       public function reminderEdit($id){
        $data = CustomerReminder::find($id);
        return view('customer/customer-all-update.reminder', compact('data'));
    }
    public function reminderUpdate(Request $request, $id){
        // Validate the request
        $validatedData = $request->validate([
            'Reminder_date' => 'required|date',
            'Reminder_Details' => 'required|string',
        ]);
    
        // Find the note by ID
        $data = CustomerReminder::find($id);
    
        // Update the note with the validated data
        $data->update([
            'date' => $validatedData['Reminder_date'],
            'details' => $validatedData['Reminder_Details'],
        ]);
    
        // Redirect back or to a specific route after the update
        return redirect()->route('new-show', $data->customer_id)->with('message', 'Reminder updated successfully');
    }

       // record add  
       public function recordAdd($id){
        $employee = Employee::all();
        return view('customer/customer-all-update.record-add',compact('id','employee'));
    }
        // record store  
        public function recordStore(Request $request){
            // Validate the request data
            $validatedData = $request->validate([
               'date' => 'required',
               'details' => 'required',
               'customer_id' => 'required',
               'Posted_by' => 'required',
               'employee_id' => 'required',
               'Amount' => 'required',
               'Type' => 'required',

           ]);
           $data = CustomerRecord::create($validatedData);
       return redirect()->route('new-show', $data->customer_id)->with('message', 'Record added successfully');
   }
     // for record edit
     public function recordEdit($id){
        $data = CustomerRecord::find($id);
        return view('customer/customer-all-update.record-edit', compact('data'));
    }
    // update record
    public function recordUpdate(Request $request, $id){
        // Validate the request
        $validatedData = $request->validate([
            'type_record' => 'required',
            'date_record0' => 'required|date',
            'details_record0' => 'required|string',
            'amount_record0' => 'required',
            'Postedby' => 'required|string',
        ]);
        // Find the note by ID
        $data = CustomerRecord::find($id);
    
        // Update the note with the validated data
        $data->update([
            'Type' => $validatedData['type_record'],
            'date' => $validatedData['date_record0'],
            'details' => $validatedData['details_record0'],
            'Amount' => $validatedData['amount_record0'],
            'Posted_by' => $validatedData['Postedby'],

        ]);
    
        // Redirect back or to a specific route after the update
        return redirect()->route('new-show', $data->customer_id)->with('message', 'Record updated successfully');
    }


    // update customer
    public function newUpdate($id) {
        // Validate the incoming request
        $validatedData = request()->validate([
            // Add validation rules for each field
            'Active' => 'required',
            'FIRSTNAME' => 'required|string',
            'sp_FIRSTNAME' => 'string',
            'BusinessName' => 'string',
            'BusinessForm' => 'string',
            'MIDDLE' => 'string',
            'sp_MIDDLE' => 'string',
            'LASTNAME' => 'string',
            'sp_LASTNAME' => 'string',
            'DOB' => 'date',
            'sp_DOB' => 'date',
            'BusinessPhone' => 'string',
            'TypeofBusines' => 'string',
            'SSN' => 'string',
            'sp_SSN' => 'string',
            'BusinessEmail' => 'email',
            'AnnRevenues' => 'numeric',
            'TypeofID' => 'string',
            'sp_TypeofID' => 'string',
            'Phone' => 'string',
            'sp_Phone' => 'string',
            'CellPhone' => 'string',
            'sp_CellPhone' => 'string',
            'email' => 'email',
            'sp_Email' => 'email',
            'ContactName' => 'string',
            'NoofEmployees' => 'numeric',
            'Contact#' => 'string',
            'EIN' => 'numeric',
            // Add more fields here based on your form
        ]);
    
        // Find the customer by ID
        $customer = Customer::find($id);
    
        // Update customer details
        $customer->update($validatedData);
    
        // Redirect back to the same page with a success message
        return redirect()->route('new-show', $customer->cus_id)->with('message', 'Client Info updated successfully');
    }

    // property update
    public function propertyUpdate(Request $request, $id) {
        // Validate the incoming request
        $request->validate([
            'Street&No.*' => 'required|string',
            'City.*' => 'required|string',
            'State.*' => 'required|string',
            'Zip.*' => 'required|string',
            'LienHolderInfo.*' => 'required|string',
        ]);
    
        // Find the customer by ID
        $customer = Customer::find($id);
    
        // Retrieve the property data
        $property = CustomerProperty::where('customer_id', $customer->cus_id)->get();
    
        // Loop through the submitted data and update each row
        for ($i = 0; $i < count($request->input('Street&No')); $i++) {
            CustomerProperty::where('customer_id', $customer->cus_id)
                ->where('id', $property[$i]->id) // Use the appropriate key to identify the property
                ->update([
                    'street_and_no' => $request->input('Street&No')[$i],
                    'city' => $request->input('City')[$i],
                    'state' => $request->input('State')[$i],
                    'zip' => $request->input('Zip')[$i],
                    'lien_holder_info' => $request->input('LienHolderInfo')[$i],
                ]);
        }
    
        // Redirect back to the same page with a success message
        return redirect()->route('new-show', $customer->cus_id)->with('message', 'Property details updated successfully');
    }

    // for address update 
    public function addressUpdate(Request $request, $id) {
        // Validate the incoming request
        $request->validate([
            'pa_street_address.*' => 'required|string',
            'pa_city.*' => 'required|string',
            'pa_country.*' => 'required|string',
            'pa_zip_code.*' => 'required|string',
            'pa_rent_or_own.*' => 'required|string',
        ]);
    
        // Find the customer by ID
        $customer = Customer::find($id);
    
        // Retrieve the address data
        $address = PhysicalAddress::where('customer_id', $customer->cus_id)->get();
    
        // Loop through the submitted data and update each row
        for ($i = 0; $i <= 3; $i++) {
            PhysicalAddress::where('customer_id', $customer->cus_id)
                ->where('id', $address[$i]->id) // Use the appropriate key to identify the address
                ->update([
                    'pa_street_address' => $request->input('pa_street_address')[$i],
                    'pa_city' => $request->input('pa_city')[$i],
                    'pa_country' => $request->input('pa_country')[$i],
                    'pa_zip_code' => $request->input('pa_zip_code')[$i],
                    // 'pa_rent_or_own' => $request->input('pa_rent_or_own')[$i],
                ]);
        }
    
        // Redirect back to the same page with a success message
        return redirect()->route('new-show', $customer->cus_id)->with('message', 'Address details updated successfully');
    }

    // vechile update 
    public function vechileUpdate(Request $request, $customerId)
{
    // Validate the incoming request
    $request->validate([
        'Vin.*' => 'required|string',
        'YrMakeModel.*' => 'required|numeric',
        'LienHolder.*' => 'required|string',
        'LienNo.*' => 'required|string',
        'LienholderPhone.*' => 'required|string',
    ]);

    // Find the customer by ID
    $customer = Customer::find($customerId);

    // Retrieve the customer's vehicles
    $customerVehicles = CustomerVehicle::where('customer_id', $customer->cus_id)->get();

    // Loop through the submitted data and update each vehicle
    for ($i = 0; $i < count($request->input('Vin')); $i++) {
        $vehicle = isset($customerVehicles[$i]) ? $customerVehicles[$i] : new CustomerVehicle();

        // Update or create the vehicle
        $vehicle->Vin = $request->input('Vin')[$i];
        $vehicle->YrMakeModel = $request->input('YrMakeModel')[$i];
        $vehicle->LienHolder = $request->input('LienHolder')[$i];
        $vehicle->LienNo = $request->input('LienNo')[$i];
        $vehicle->LienholderPhone = $request->input('LienholderPhone')[$i];
        $vehicle->customer_id = $customer->cus_id;

        $vehicle->save();
    }

    // Delete any extra vehicles if the count decreased
    $extraVehicles = count($customerVehicles) - count($request->input('Vin'));
    if ($extraVehicles > 0) {
        $customerVehicles->slice(-$extraVehicles)->each(function ($vehicle) {
            $vehicle->delete();
        });
    }

    // Redirect back to the same page with a success message
    return redirect()->route('new-show', $customer->cus_id)->with('message', 'Vehicle details updated successfully');
}
    
// driver update 
public function driverUpdate(Request $request, $customerId)
{
    // Validate the incoming request
    $request->validate([
        'Excluded.*' => 'required|string',
        'FirstName.*' => 'required|string',
        'LastName.*' => 'required|string',
        'DOB.*' => 'required|date',
        'IDType.*' => 'required|string',
        'ID/DLNo.*' => 'required|string',
    ]);

    // Find the customer by ID
    $customer = Customer::find($customerId);

    // Retrieve the customer's drivers
    $customerDrivers = CustomerDriver::where('customer_id', $customer->cus_id)->get();

    // Loop through the submitted data and update each driver
    for ($i = 0; $i < count($request->input('Excluded')); $i++) {
        $driver = isset($customerDrivers[$i]) ? $customerDrivers[$i] : new CustomerDriver();

        // Update or create the driver
        $driver->excluded = $request->input('Excluded')[$i];
        $driver->first_name = $request->input('FirstName')[$i];
        $driver->last_name = $request->input('LastName')[$i];
        $driver->dob = $request->input('DOB')[$i];
        $driver->id_type = $request->input('IDType')[$i];
        $driver->id_dl_no = $request->input('ID/DLNo')[$i];
        $driver->customer_id = $customer->cus_id;

        $driver->save();
    }

    // Delete any extra drivers if the count decreased
    $extraDrivers = count($customerDrivers) - count($request->input('Excluded'));
    if ($extraDrivers > 0) {
        $customerDrivers->slice(-$extraDrivers)->each(function ($driver) {
            $driver->delete();
        });
    }

    // Redirect back to the same page with a success message
    return redirect()->route('new-show', $customer->cus_id)->with('message', 'Driver details updated successfully');
}

// product update 
public function productUpdate(Request $request,$id ){
    $column = $request->input('column');
    
   // Validate the incoming request
   $request->validate([
    'Product_type.*' => 'required|string',
    'CarrierVendor.*' => 'required|string',
    'PolicyNumber_product.*' => 'required|string',
    'Product.*' => 'required|string',
    'EffectiveDate.*' => 'required|date',
    'EFTDate.*' => 'required|date',
    '#ofInsureds.*' => 'required|numeric',
    'InsuredItems.*' => 'required|numeric',
    'Lien.*' => 'required|numeric',
    'BasePremium.*' => 'required|numeric',
    'Totalfees.*' => 'required|numeric',
    'TermPremium.*' => 'required|numeric',
    'Term.*' => 'required|numeric',
    'AnnualPremium.*' => 'required|numeric',
    'AmountDue.*' => 'required|numeric',
    'PymtBasePrem.*' => 'required|numeric',
    'DueDate.*' => 'required|date',
    'PaidDate.*' => 'required|date',
    'NextAmount.*' => 'required|numeric',
    'Dueon.*' => 'required|date',
    'ReceivedBy.*' => 'required|string',
]);


        // Find the customer by ID
        $customer = Customer::find($id);

        // Retrieve the address data
        $product = CustomerProduct::where('customer_id', $customer->cus_id)->get();

        // Loop through the submitted data and update each row
        for ($i = 0; $i <= 4; $i++) {
            CustomerProduct::where('customer_id', $customer->cus_id)
                ->where('id', $product[$i]->id) // Use the appropriate key to identify the address
                ->update([
                    'Product_type' => $request->input("Product_type$i"),
                    'CarrierVendor' => $request->input("CarrierVendor$i"),
                    'PolicyNumber_product' => $request->input("PolicyNumber_product$i"),
                    'Product' => $request->input("Product$i"),
                    'EffectiveDate' => $request->input("EffectiveDate$i"),
                    'EFTDate' => $request->input("EFTDate$i"),
                    '#ofInsureds' => $request->input("#ofInsureds$i"),
                    'InsuredItems' => $request->input("InsuredItems$i"),
                    'Lien' => $request->input("Lien$i"),
                    'BasePremium' => $request->input("BasePremium$i"),
                    'Totalfees' => $request->input("Totalfees$i"),
                    'TermPremium' => $request->input("TermPremium$i"),
                    'Term' => $request->input("Term$i"),
                    'AnnualPremium' => $request->input("AnnualPremium$i"),
                    'AmountDue' => $request->input("AmountDue$i"),
                    'PymtBasePrem' => $request->input("PymtBasePrem$i"),
                    'DueDate' => $request->input("DueDate$i"),
                    'PaidDate' => $request->input("PaidDate$i"),
                    'NextAmount' => $request->input("NextAmount$i"),
                    'Dueon' => $request->input("Dueon$i"),
                    'ReceivedBy' => $request->input("ReceivedBy$i"),
                ]);
        }

    return redirect()->route('new-show', $customer->cus_id)->with('message', 'Product details updated successfully');
}



    // store function for new customer
    public function newStore(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            // Customer Fields
            'Active' => 'required',
            'FIRSTNAME' => 'required',
            'MIDDLE' => 'nullable',
            'LASTNAME' => 'required',
            'DOB' => 'required|date',
            'SSN' => 'required',
            'TypeofID' => 'required',
            'Phone' => 'required',
            'CellPhone' => 'required',
            'email' => 'required|email|unique:customers,email',
    
            // Business Fields
            'BusinessName' => 'required',
            'BusinessForm' => 'required',
            'BusinessPhone' => 'required',
            'TypeofBusines' => 'required',
            'BusinessEmail' => 'required|email',
            'AnnRevenues' => 'required|numeric',
            'ContactName' => 'required',
            'NoofEmployees' => 'required|integer',
            'Contact#' => 'required',
            'EIN' => 'required',
    
            // Partner/Spouse Fields
            'sp_FIRSTNAME' => 'nullable',
            'sp_MIDDLE' => 'nullable',
            'sp_LASTNAME' => 'nullable',
            'sp_DOB' => 'nullable|date',
            'sp_SSN' => 'nullable',
            'sp_TypeofID' => 'nullable',
            'sp_Phone' => 'nullable',
            'sp_CellPhone' => 'nullable',
            'sp_Email' => 'nullable|email',
        ]);
    
        // Create a new customer using the validated data
        $customer = Customer::create($validatedData);

        // address
        $addressData = [
            'type_of_address' => $request->input('type_of_address'),
            'pa_street_address' => $request->input('pa_street_address'),
            'pa_city' => $request->input('pa_city'),
            'pa_country' => $request->input('pa_country'),
            'pa_state' => $request->input('pa_state'),
            'pa_zip_code' => $request->input('pa_zip_code'),
            'pa_rent_or_own' => $request->input('pa_rent_or_own'),
            'customer_id' => $customer->cus_id
        ];
        
        PhysicalAddress::create($addressData);

        // for address array
        $addressDataArray = [];

// Assuming the maximum number of addresses is 10, you can adjust this as needed
$maxAddresses = $request->input('total_address');

for ($i = 0; $i <= $maxAddresses; $i++) {
    $fieldNamePrefix = $i;

    // Check if the address data for the current index exists in your form
    if ($request->has("type_of_address$fieldNamePrefix")) {
        $addressDataArray[] = [
            'type_of_address' => $request->input("type_of_address$fieldNamePrefix"),
            'pa_street_address' => $request->input("pa_street_address$fieldNamePrefix"),
            'pa_city' => $request->input("pa_city$fieldNamePrefix"),
            'pa_country' => $request->input("pa_country$fieldNamePrefix"),
            // 'pa_state' => $request->input("pa_state$fieldNamePrefix"),
            'pa_zip_code' => $request->input("pa_zip_code$fieldNamePrefix"),
            'pa_rent_or_own' => $request->input("pa_rent_or_own$fieldNamePrefix"),
            'customer_id' => $customer->cus_id
        ];
    }
}
// Bulk insert the PhysicalAddress data
PhysicalAddress::insert($addressDataArray);

// notes added
$maxNotes = 5;

for ($i = 0; $i <= $maxNotes; $i++) {
    // Check if the address data for the current index exists in your form
    if ($request->has("notes_date$i")) {
        $notesDataArray[] = [
            'date' => $request->input("notes_date$i"),
            'details' => $request->input("notes_Details$i"),
            'customer_id' => $customer->cus_id
        ];
    }
}
// Bulk insert the notes data
CustomerNotes::insert($notesDataArray);

// record added
$maxRecord = 5;

for ($i = 0; $i <= $maxRecord; $i++) {
    // Check if the address data for the current index exists in your form
    if ($request->has("type_record$i")) {
        $recordDataArray[] = [
            'date' => $request->input("date_record$i"),
            'details' => $request->input("details_record$i"),
            'Amount' => $request->input("amount_record$i"),
            'employee_id' => $request->input("employee_id0"),
            'Posted_by' => $request->input("Postedby$i"),
            'Type' => $request->input("type_record$i"),

            'customer_id' => $customer->cus_id
        ];
    }
}
// Bulk insert the notes data
CustomerRecord::insert($recordDataArray);

// reminder multiple
$maxReminder = 5;

for ($i = 0; $i <= $maxReminder; $i++) {
    // Check if the address data for the current index exists in your form
    if ($request->has("Reminder_date$i")) {
        $reminderDataArray[] = [
            'date' => $request->input("Reminder_date$i"),
            'details' => $request->input("Reminder_Details$i"),
            'customer_id' => $customer->cus_id
        ];
    }
}
// Bulk insert the notes data
CustomerReminder::insert($reminderDataArray);

// for product add single 
$productData = [
    'Product_type' => $request->input('Product_type'),
    'CarrierVendor' => $request->input('CarrierVendor'),
    'PolicyNumber_product' => $request->input('PolicyNumber_product'),
    'Product' => $request->input('Product'),
    'EffectiveDate' => $request->input('EffectiveDate'),
    'EFTDate' => $request->input('EFTDate'),
    '#ofInsureds' => $request->input('#ofInsureds'),
    'InsuredItems' => $request->input('InsuredItems'),
    'Lien' => $request->input('Lien'),
    'BasePremium' => $request->input('BasePremium'),
    'Totalfees' => $request->input('Totalfees'),
    'TermPremium' => $request->input('TermPremium'),
    'Term' => $request->input('Term'),
    'AnnualPremium' => $request->input('AnnualPremium'),
    'AmountDue' => $request->input('AmountDue'),
    'PymtBasePrem' => $request->input('PymtBasePrem'),
    'DueDate' => $request->input('DueDate'),
    'PaidDate' => $request->input('PaidDate'),
    'NextAmount' => $request->input('NextAmount'),
    'Dueon' => $request->input('Dueon'),
    'ReceivedBy' => $request->input('ReceivedBy'),
    'customer_id' => $customer->cus_id
];

CustomerProduct::create($productData);

// bulk products add 
$maxproducts = $request->input('productMax');

for ($i = 0; $i <= $maxproducts; $i++) {
    $fieldNamePrefix = $i;

    // Check if the address data for the current index exists in your form
    if ($request->has("Product_type$fieldNamePrefix")) {
        $productsDataArray[] = [
            'Product_type' => $request->input("Product_type$fieldNamePrefix"),
            'CarrierVendor' => $request->input("CarrierVendor$fieldNamePrefix"),
            'PolicyNumber_product' => $request->input("PolicyNumber_product$fieldNamePrefix"),
            'Product' => $request->input("Product$fieldNamePrefix"),
            'EffectiveDate' => $request->input("EffectiveDate$fieldNamePrefix"),
            'EFTDate' => $request->input("EFTDate$fieldNamePrefix"),
            '#ofInsureds' => $request->input("#ofInsureds$fieldNamePrefix"),
            'InsuredItems' => $request->input("InsuredItems$fieldNamePrefix"),
            'Lien' => $request->input("Lien$fieldNamePrefix"),
            'BasePremium' => $request->input("BasePremium$fieldNamePrefix"),
            'Totalfees' => $request->input("Totalfees$fieldNamePrefix"),
            'TermPremium' => $request->input("TermPremium$fieldNamePrefix"),
            'Term' => $request->input("Term$fieldNamePrefix"),
            'AnnualPremium' => $request->input("AnnualPremium$fieldNamePrefix"),
            'AmountDue' => $request->input("AmountDue$fieldNamePrefix"),
            'PymtBasePrem' => $request->input("PymtBasePrem$fieldNamePrefix"),
            'DueDate' => $request->input("DueDate$fieldNamePrefix"),
            'PaidDate' => $request->input("PaidDate$fieldNamePrefix"),
            'NextAmount' => $request->input("NextAmount$fieldNamePrefix"),
            'Dueon' => $request->input("Dueon$fieldNamePrefix"),
            'ReceivedBy' => $request->input("ReceivedBy$fieldNamePrefix"),
            // Add other fields as needed
            'customer_id' => $customer->cus_id
        ];
    }
}
// Bulk insert the products data
CustomerProduct::insert($productsDataArray);

// add vehicle 
$vehicleData = [
    'Vin' => $request->input('Vin'),
    'YrMakeModel' => $request->input('YrMakeModel'),
    'LienHolder' => $request->input('LienHolder'),
    'LienNo' => $request->input('LienNo'),
    'LienholderPhone' => $request->input('LienholderPhone'),
 
    'customer_id' => $customer->cus_id
];

CustomerVehicle::create($vehicleData);
// bulk vehicle add
// Assuming the maximum number of addresses is 10, you can adjust this as needed
$vehicleMax = $request->input('vehicleMax');

for ($i = 0; $i <= $vehicleMax; $i++) {

    // Check if the address data for the current index exists in your form
    if ($request->has("Vin$i")) {
        $vehicleDataArray[] = [
            'Vin' => $request->input("Vin$i"),
            'YrMakeModel' => $request->input("YrMakeModel$i"),
            'LienHolder' => $request->input("LienHolder$i"),
            'LienNo' => $request->input("LienNo$i"),
            'LienholderPhone' => $request->input("LienholderPhone$i"),         
            'customer_id' => $customer->cus_id
        ];
    }
}
// Bulk insert the vehicle data
CustomerVehicle::insert($vehicleDataArray);

// property add single 
$propertyData = [
    'street_and_no' => $request->input('Street&No'),
    'city' => $request->input('City'),
    'state' => $request->input('State'),
    'zip' => $request->input('Zip'),
    'lien_holder_info' => $request->input('LienHolderInfo'),
    'customer_id' => $customer->cus_id
];

CustomerProperty::create($propertyData);
// bulk property add
$propertyMax = $request->input('propertymax');

for ($i = 0; $i <= $propertyMax; $i++) {

    // Check if the address data for the current index exists in your form
    if ($request->has("Street&No$i")) {
        $propertyDataArray[] = [
            'street_and_no' => $request->input("Street&No$i"),
            'city' => $request->input("City$i"),
            'state' => $request->input("State$i"),
            'zip' => $request->input("Zip$i"),
            'lien_holder_info' => $request->input("LienHolderInfo$i"),
            'customer_id' => $customer->cus_id
        ];
    }
}
// Bulk insert the property data
CustomerProperty::insert($propertyDataArray);

// add driver single 
$driversData = [
    'excluded' => $request->input('Excluded'),
    'first_name' => $request->input('FirstName1'),
    'last_name' => $request->input('LastName1'),
    'dob' => $request->input('DOB1'),
    'id_type' => $request->input('IDType'),
    'id_dl_no' => $request->input('ID/DLNo'),
    'customer_id' => $customer->cus_id,
];

CustomerDriver::create($driversData);
// bulk driver add 
$driverMax = $request->input('diverMax');

for ($i = 2; $i <= $driverMax; $i++) {

    // Check if the address data for the current index exists in your form
    if ($request->has("Excluded$i")) {
        $driverDataArray[] = [
            'excluded' => $request->input("Excluded$i"),
            'first_name' => $request->input("FirstName$i"),
            'last_name' => $request->input("LastName$i"),
            'dob' => $request->input("DOB$i"),
            'id_type' => $request->input("IDType$i"),
            'id_dl_no' => $request->input("ID/DLNo$i"),
            'customer_id' => $customer->cus_id
        ];
    }
}
// Bulk insert the driver data
CustomerDriver::insert($driverDataArray);
    
// add record single 
$notes = Notes::create([
    'Type' => $request->input('type_record'),
    'date' => $request->input('date_record'),
    'details' => $request->input('details_record'),
    'Posted_by' => $request->input('Postedby'),
    'Amount' => $request->input('amount_record'),


    // 'todo_list' => $request->input('todo_list'),
    // 'remainder' => $request->input('remainder'),
    'employee_id' => $request->input('employee_id'),
    'customer_cus_id' => $customer->cus_id,
    'customer_email' => $request->input('email'),



]);
        return redirect()->route('customer.index')->with('success', 'Customer created successfully');
    }
    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function create()
    {
        // $customers = Customer::select('cus_id','name')->get();
        $method = "POST";
        $btnText = "Add";
        $url = route('customer.store');
        $moreFieldFalse = false;
        $employee = Employee::all();

        return view('customer.create',compact('method','btnText','url','moreFieldFalse','employee'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CustomerFormRequest $request)
    {   
        // dd($request);
        $request->validated();
      
        $customer = Customer::create([
            'cus_or_lead' => $request->input('cus_or_lead'),
            'account_name' => $request->input('account_name'),
            'eft' => $request->input('eft'),
            'cus_type' => $request->input('cus_type'),
            'status' => $request->input('status'),
            'referral_src' => $request->input('refferal_src'),
            'email' => $request->input('cus_email'),
        ]);

        $notes = Notes::create([
            'heading' => $request->input('heading'),
            'status' => $request->input('status1'),
            'record_of' => $request->input('record_of'),
            'date' => $request->input('date1'),
            'time' => $request->input('time1'),
            'details' => $request->input('details'),
            'todo_list' => $request->input('todo_list'),
            'remainder' => $request->input('remainder'),
            'employee_id' => $request->input('employee_id'),
            'customer_cus_id' => $customer->cus_id,
            'customer_email' => $request->input('cus_email'),
            'Actual_Time' => $request->input('Actual_Time'),
            'Estimated_Time' => $request->input('Estimated_Time'),
            'Start_Time' => $request->input('Start_Time'),
            'End_Time' => $request->input('End_Time'),


        ]);
        $base_premium1 = $request->input('base_premium');
        $total_premium1 = $request->input('total_premium');
        $type1 = $request->input('ins_type');


        $paymentDetailData = [
            'typ_of_pay' => $request->input('pay_type'),
            'carrier_name' => $request->input('carrier_name'),
            'policy_num' => $request->input('policy_no'),
            'due_amount' => $request->input('due_amount'),
            'due_date' => $request->input('due_date'),

            'Amount_Paid' => $request->input('Amount_Paid'),
            'base_premium' => $base_premium1[0],
            'total_premium' => $total_premium1[0],
            'type' => $type1[0],


            'paid_date' => $request->input('paid_date'),
            'mode_of_pay' => $request->input('mode_of_pay'),
            'received_by' => $request->input('received_by'),
            'new_due_amount' => $request->input('new_due_amount'),
            'new_due_date' => $request->input('new_due_date'),
            'customer_id' => $customer->cus_id
        ];

        PaymentDetail::create($paymentDetailData);
        
        // driver 
        $driver_name = $request->input('driver_name');
        $relationship = $request->input('relationship');
        $f_name = $request->input('f_name');
        $m_name = $request->input('m_name');
        $l_name = $request->input('l_name');
        $email = $request->input('email');
        $phone = $request->input('phone');
        $gender = $request->input('gender');
        $dob = $request->input('dob');
        $ss_no = $request->input('ss_no');
        $id_no = $request->input('id_no');
        $id_type = $request->input('id_type');
        $emp_or_bsn_name = $request->input('emp_or_bsn_name');
        $type_of_bsn_or_work = $request->input('type_of_bsn_or_work');
        $ein_no = $request->input('ein_no');
        $bsn_work_phone = $request->input('bsn_work_phone');
        
        for ($i=0; $i < count($driver_name); $i++) { 
            $driverSave = [
                'driver_name' => $driver_name[$i], 
                'relationship' => $relationship[$i], 
                'f_name' => $f_name[$i], 
                'm_name' => $m_name[$i], 
                'l_name' => $l_name[$i], 
                'email' => $email[$i], 
                'phone' => $phone[$i], 
                'gender' => $gender[$i], 
                'dob' => $dob[$i], 
                'ss_no' => $ss_no[$i], 
                'id_no' => $id_no[$i], 
                'id_type' => $id_type[$i],
                'employer_or_bsn_name' => $emp_or_bsn_name[$i],
                'type_of_bsn_or_work' => $type_of_bsn_or_work[$i],
                'ein' => $ein_no[$i],
                'bsn_or_work_phone' => $bsn_work_phone[$i],
                'customer_id' => $customer->cus_id
            ];
            DriverDetail::create($driverSave);
        }

        // $physicalAddressData = [
        //     'type_of_address' => $request->input('type_of_address'),
            
        //     'pa_street_address' => $request->input('pa_street_address'),
        //     'pa_city' => $request->input('pa_city'),
        //     'pa_country' => $request->input('pa_country'),
        //     'pa_state' => $request->input('pa_state'),
        //     'pa_zip_code' => $request->input('pa_zip_code'),
        //     'pa_rent_or_own' => $request->input('pa_rent_or_own'),
        //     'customer_id' => $customer->cus_id
        // ];
        // PhysicalAddress::create($physicalAddressData);

        // Handle the first address (assuming you have the form fields for the first address in your form)
$addressData = [
    'type_of_address' => $request->input('type_of_address'),
    'pa_street_address' => $request->input('pa_street_address'),
    'pa_city' => $request->input('pa_city'),
    'pa_country' => $request->input('pa_country'),
    'pa_state' => $request->input('pa_state'),
    'pa_zip_code' => $request->input('pa_zip_code'),
    'pa_rent_or_own' => $request->input('pa_rent_or_own'),
    'customer_id' => $customer->cus_id
];

PhysicalAddress::create($addressData);

$addressDataArray = [];

// Assuming the maximum number of addresses is 10, you can adjust this as needed
$maxAddresses = 10;

for ($i = 0; $i < $maxAddresses; $i++) {
    $fieldNamePrefix = "address-$i";

    // Check if the address data for the current index exists in your form
    if ($request->has("type_of_address$fieldNamePrefix")) {
        $addressDataArray[] = [
            'type_of_address' => $request->input("type_of_address$fieldNamePrefix"),
            'pa_street_address' => $request->input("pa_street_address$fieldNamePrefix"),
            'pa_city' => $request->input("pa_city$fieldNamePrefix"),
            'pa_country' => $request->input("pa_country$fieldNamePrefix"),
            'pa_state' => $request->input("pa_state$fieldNamePrefix"),
            'pa_zip_code' => $request->input("pa_zip_code$fieldNamePrefix"),
            'pa_rent_or_own' => $request->input("pa_rent_or_own$fieldNamePrefix"),
            'customer_id' => $customer->cus_id
        ];
    }
}

// Bulk insert the PhysicalAddress data
PhysicalAddress::insert($addressDataArray);


        // $mailingAddressData = [
        //     'ma_street_address' => $request->input('ma_street_address'),
        //     'ma_city' => $request->input('ma_city'),
        //     'ma_country' => $request->input('ma_country'),
        //     'ma_state' => $request->input('ma_state'),
        //     'ma_zip_code' => $request->input('ma_zip_code'),
        //     'ma_rent_or_own' => $request->input('ma_rent_or_own'),
        //     'customer_id' => $customer->cus_id
        // ];

        // $workBussinessAddressData = [
        //     'wb_street_address' => $request->input('wb_street_address'),
        //     'wb_city' => $request->input('wb_city'),
        //     'wb_country' => $request->input('wb_country'),
        //     'wb_state' => $request->input('wb_state'),
        //     'wb_zip_code' => $request->input('wb_zip_code'),
        //     'wb_rent_or_own' => $request->input('wb_rent_or_own'),
        //     'customer_id' => $customer->cus_id
        // ];

        // MailingAddress::create($mailingAddressData);
        // WorkBussinessAddress::create($workBussinessAddressData);
        

            $insured_item_no = $request->input('insured_item_no');

            $ins_com = $request->input('ins_com');
            $policy_no = $request->input('ins_policy_no');
            $type = $request->input('ins_type');
            $year = $request->input('ins_year');
            $make = $request->input('ins_make');
            $model = $request->input('ins_model');
            $vin_no = $request->input('ins_vin_no');
            $liability_limit = $request->input('liability_limit');
            $comp_deductible = $request->input('comp_deductible');
            $collison_deductible = $request->input('collison_deductible');
            $um_uim_bi_limit = $request->input('um_uim_bi_limit');
            $um_uim_pd = $request->input('um_uim_pd');
            $rent_amount = $request->input('rent_amount');
            $towing_amount = $request->input('towing_amount');
            $gap = $request->input('gap');
            $pip_amount = $request->input('pip_amount');
            $med_amount = $request->input('med_amount');
            $plan = $request->input('plan');

            
            for ($i=0; $i < count($ins_com); $i++) {             
                $InsuredItems = [
                    'insured_item_no' => $insured_item_no[$i],

                    'ins_com' => $ins_com[$i],
                    'policy_no' => $policy_no[$i],
                    'type' => $type[$i],
                    'year' => $year[$i],
                    'make' => $make[$i],
                    'model' => $model[$i],
                    'vin_no' => $vin_no[$i],
                    'liability_limit' => $liability_limit[$i],
                    'comp_deductible' => $comp_deductible[$i],
                    'collison_deductible' => $collison_deductible[$i],
                    'um_uim_bi_limit' => $um_uim_bi_limit[$i],
                    'um_uim_pd' => $um_uim_pd[$i],
                    'rent_amount' => $rent_amount[$i],
                    'towing_amount' => $towing_amount[$i],
                    'gap' => $gap[$i],
                    'pip_amount' => $pip_amount[$i],
                    'med_amount' => $med_amount[$i],
                    'plan' => $plan[$i],

                    'customer_id' => $customer->cus_id
                ];
                InsuredItem::create($InsuredItems);
            }

            $item_no = $request->input('lh_item_no');
            $account = $request->input('lh_account');
            $address = $request->input('lh_address');
            $city = $request->input('lh_city');
            $state = $request->input('lh_state');
            $zip = $request->input('lh_zip');
            $contact_name = $request->input('lh_con_name');
            $phone_no = $request->input('lh_phone_no');
            $email = $request->input('lh_email');

            for ($i=0; $i < count($request->input('lh_item_no')); $i++) { 
                $lienInfo = [
                    'item_no' => $item_no[$i],
                    'account' => $account[$i],
                    'address' => $address[$i],
                    'city' => $city[$i],
                    'state' => $state[$i],
                    'zip' => $zip[$i],
                    'contact_name' => $contact_name[$i],
                    'phone_no' => $phone_no[$i],
                    'email' => $email[$i],
                    'customer_id' => $customer->cus_id
                ];
                LienInfo::create($lienInfo);
            }

        $base_premium = $request->input('base_premium');
        $crime_prevention_fee = $request->input('crime_prevention_fee');
        $policy_fee = $request->input('policy_fee');
        $agency_fee = $request->input('agency_fee');
        $other_fees = $request->input('other_fees');
        $total_premium = $request->input('total_premium');

        $late_fee = $request->input('late_fee');
        $reinstatement_fee = $request->input('reinstatement_fee');
        $installment_fee = $request->input('installment_fee');
        $credit_card_fee = $request->input('credit_card_fee');
        $misc_fee = $request->input('misc_fee');


        for ($i=0; $i < count($base_premium); $i++) { 
            $dataSave = [
                'base_premium' => $base_premium[$i],
                'crime_prevention_fee' => $crime_prevention_fee[$i],
                'policy_fee' => $policy_fee[$i],
                'agency_fee' => $agency_fee[$i],
                'other_fees' => $other_fees[$i],
                'total_premium' => $total_premium[$i],
                'customer_id' => $customer->cus_id,

                'late_fee' => $late_fee[$i],
                'reinstatement_fee' => $reinstatement_fee[$i],
                'installment_fee' => $installment_fee[$i],
                'credit_card_fee' => $credit_card_fee[$i],
                'misc_fee' => $misc_fee[$i],




            ];
            PremiumCalculation::create($dataSave);
        }

        $datesAndAmount = [
            'effective_date' => $request->input('effective_date'),
            'expiry_date' => $request->input('expiry_date'),
            'reminder_date' => $request->input('reminder_date'),
            'canc_notice_date' => $request->input('canc_notice_date'),
            'due_date' => $request->input('da_due_date'),
            'date_paid' => $request->input('da_date_paid'),

            'new_due_date' => $request->input('new_due_date'),
            'eft_date' => $request->input('eft_date'),


            'new_amount_due' => $request->input('new_amount_due'),
            'customer_id' => $customer->cus_id,
        ];
        DatesAndAmount::create($datesAndAmount);
        

        return redirect()->back()->with('success','record added successfully...!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $customer = Customer::findOrFail($id);
        $paymentDetail = PaymentDetail::where('customer_id',$id)->get();
        $driverDetail = DriverDetail::where('customer_id',$id)->get();
        $physicalAddress = PhysicalAddress::where('customer_id',$id)->get();
        $mailingAddress = MailingAddress::where('customer_id',$id)->get();
        $workBussinessAddress = WorkBussinessAddress::where('customer_id',$id)->get();
        $insuredItem = InsuredItem::where('customer_id',$id)->get();
        $lienInfo = LienInfo::where('customer_id',$id)->get();
        $premiumCalculation = PremiumCalculation::where('customer_id',$id)->get();
        $datesAndAmount = DatesAndAmount::where('customer_id',$id)->get();

        $notes = Notes::where('customer_cus_id', $id)
        ->orderBy('created_at', 'desc') // Order by created_at in descending order
        ->get();

        return view('customer.show',compact('customer','paymentDetail','driverDetail','insuredItem','premiumCalculation','lienInfo','physicalAddress','mailingAddress','workBussinessAddress','datesAndAmount','notes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $InsLienPre = DB::table('insured_items')
        ->join('customers','insured_items.customer_id','=','customers.cus_id')
        ->join('lien_infos','customers.cus_id','=','lien_infos.customer_id')
        ->join('premium_calculations','customers.cus_id','=','premium_calculations.customer_id')
        ->select('insured_items.*','lien_infos.*','premium_calculations.*')
        ->get();

        $url = 'customer' . "/" . $id;
        $method = 'PUT';
        $btnText = "Update";
        $moreFieldFalse = false;
        $customer = Customer::findOrFail($id);
        $paymentDetail = PaymentDetail::where('customer_id',$id)->first();
        $driverDetail = DriverDetail::where('customer_id',$id)->get();

        $physicalAddress = PhysicalAddress::where('customer_id',$id)->first();
        $mailingAddress = MailingAddress::where('customer_id',$id)->first();
        $workBussinessAddress = WorkBussinessAddress::where('customer_id',$id)->first();
        $datesAndAmount = DatesAndAmount::where('customer_id',$id)->first();
        
        // $insuredItem = InsuredItem::where('customer_id',$id)->get();
        // $lienInfo = LienInfo::where('customer_id',$id)->get();
        // $premiumCalculation = PremiumCalculation::where('customer_id',$id)->get();
        return view('customer.edit',compact('customer','paymentDetail','driverDetail','physicalAddress','mailingAddress','workBussinessAddress','datesAndAmount','url','moreFieldFalse','method','btnText','InsLienPre'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function update(CustomerFormRequest $request, Customer $customer)
    {
        // echo "<pre>";
        // echo "</pre>";
        // exit();
        $request->validated();
        // $customer = Customer::where('cus_id',$customer->cus_id)->update([
        //     'cus_or_lead' => $request->input('cus_or_lead'),
        //     'account_name' => $request->input('account_name'),
        //     'name' => $request->input('cus_name'),
        //     'eft' => $request->input('eft'),
        //     'cus_type' => $request->input('cus_type'),
        //     'status' => $request->input('status'),
        //     'referral_src' => $request->input('refferal_src'),
        // ]);

        // $paymentDetailData = [
        //     'typ_of_pay' => $request->input('pay_type'),
        //     'carrier_name' => $request->input('carrier_name'),
        //     'policy_num' => $request->input('policy_no'),
        //     'due_amount' => $request->input('due_amount'),
        //     'due_date' => $request->input('due_date'),
        //     'paid_date' => $request->input('paid_date'),
        //     'mode_of_pay' => $request->input('mode_of_pay'),
        //     'received_by' => $request->input('received_by'),
        //     'new_due_amount' => $request->input('new_due_amount'),
        //     'new_due_date' => $request->input('new_due_date'),
        //     'customer_id' => $customer->cus_id
            // 'customer_id' => $request->input('customer_id')
        // ];
        // PaymentDetail::where('customer_id',$customer->cus_id)->update($paymentDetailData);
        $driver_id = $request->input('driver_id');
        $driver_name = $request->input('driver_name');
        $relationship = $request->input('relationship');
        $f_name = $request->input('f_name');
        $m_name = $request->input('m_name');
        $l_name = $request->input('l_name');
        $email = $request->input('email');
        $phone = $request->input('phone');
        $gender = $request->input('gender');
        $dob = $request->input('dob');
        $ss_no = $request->input('ss_no');
        $id_no = $request->input('id_no');
        $id_type = $request->input('id_type');
        // $customer_id = $request->input('customer_id');

        
        for ($i=0; $i < count($driver_name); $i++) { 
            
            

            $driverSave = [
                'driver_name' => $driver_name[$i],
                'relationship' => $relationship[$i], 
                'f_name' => $f_name[$i], 
                'm_name' => $m_name[$i], 
                'l_name' => $l_name[$i], 
                'email' => $email[$i], 
                'phone' => $phone[$i], 
                'gender' => $gender[$i], 
                'dob' => $dob[$i], 
                'ss_no' => $ss_no[$i], 
                'id_no' => $id_no[$i], 
                'id_type' => $id_type[$i], 
                'customer_id' => $customer->cus_id,
                // 'customer_id' => $request->input('customer_id'), 
            ];
            DriverDetail::where('customer_id',$customer->cus_id)->where('id',$driver_id[$i])->update($driverSave);
        }
        exit();
        
        // $CustomerOtherDetail = [
        //     'phy_address' => $request->input('phy_address'),
        //     'city' => $request->input('city'),
        //     'country' => $request->input('country'),
        //     'state' => $request->input('state'),
        //     'zip_code' => $request->input('zip_code'),
        //     'emp_or_bsn_name' => $request->input('emp_or_bsn_name'),
        //     'type_of_bsn_or_work' => $request->input('type_of_bsn_or_work'),
        //     'rent_or_own' => $request->input('rent_or_own'),
        //     'mailing_addr' => $request->input('mailing_addr'),
        //     'ein_no' => $request->input('ein_no'),
        //     'bsn_or_work_phone' => $request->input('bsn_or_work_phone'),
        //     'bsn_web' => $request->input('bsn_web'),
        //     'bsn_addr' => $request->input('bsn_addr'),
        //     'customer_id' => $customer->cus_id,
        //     // 'customer_id' => $request->input('customer_id'),
        // ];
        // CustomerOtherDetail::where('customer_id',$customer->cus_id)->update($CustomerOtherDetail);
        // exit();
        $InsuredItems = [
            'insured_item_no' => $request->input('insured_item_no'),

            'ins_com' => $request->input('ins_com'),
            'policy_no' => $request->input('policy_no'),
            'type' => $request->input('type'),
            'year' => $request->input('ins_year'),
            'make' => $request->input('ins_make'),
            'model' => $request->input('ins_model'),
            'vin_no' => $request->input('ins_vin_no'),
            'liability_limit' => $request->input('liability_limit'),
            'comp_deductible' => $request->input('comp_deductible'),
            'collison_deductible' => $request->input('collison_deductible'),
            'um_uim_bi_deduct' => $request->input('um_uim_bi_deduct'),
            'um_uim_pd' => $request->input('um_uim_pd'),
            'rent_amount' => $request->input('rent_amount'),
            'towing_amount' => $request->input('towing_amount'),
            'gap' => $request->input('gap'),
            'pip_amount' => $request->input('pip_amount'),
            'med_amount' => $request->input('med_amount'),
            // 'customer_id' => $customer->cus_id,
            // 'lh_name' => $request->input('lh_name'),
        ];
        InsuredItem::where('customer_id',$customer->cus_id)->update($InsuredItems);


        $LienInfoData = [
            'item_no' => $request->input('lh_item_no'),
            'account' => $request->input('lh_account'),
            'address' => $request->input('lh_addr'),
            'city' => $request->input('lh_city'),
            'state' => $request->input('lh_state'),
            'zip' => $request->input('lh_zip'),
            'con_name' => $request->input('lh_con_name'),
            'phone_no' => $request->input('lh_phone_no'),
            'email' => $request->input('lh_email'),
        ];
        LienInfo::where('customer_id',$customer->cus_id)->update($LienInfoData);
        
        $base_premium = $request->input('base_premium');
        $crime_prevention_fee = $request->input('crime_prevention_fee');
        $policy_fee = $request->input('policy_fee');
        $agency_fee = $request->input('agency_fee');
        $total_premium = $request->input('total_premium');
        $exp_date = $request->input('exp_date');
        $reminder_date = $request->input('reminder_date');
        $canc_notice_date = $request->input('canc_notice_date');
        $due_date = $request->input('pre_due_date');
        $next_amount_due = $request->input('next_amount_due');
        $paid_date = $request->input('pre_paid_date');
        $new_amount_due = $request->input('new_amount_due');
        $new_due_date = $request->input('pre_new_due_date');

        for ($i=0; $i < count($base_premium); $i++) { 
            $dataSave = [
                'base_premium' => $base_premium[$i],
                'crime_prevention_fee' => $crime_prevention_fee[$i],
                'policy_fee' => $policy_fee[$i],
                'agency_fee' => $agency_fee[$i],
                'total_premium' => $total_premium[$i],
                'exp_date' => $exp_date[$i],
                'reminder_date' => $reminder_date[$i],
                'canc_notice_date' => $canc_notice_date[$i],
                'due_date' => $due_date[$i],
                'next_amount_due' => $next_amount_due[$i],
                'paid_date' => $paid_date[$i],
                'new_amount_due' => $new_amount_due[$i],
                'new_due_date' => $new_due_date[$i],
                'customer_id' => $customer->cus_id
            ];
            PremiumCalculation::create($dataSave);
        }

        return redirect()->back()->with('success','record added successfully...!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        if ($customer) {
            $customer->customer_driver()->delete();
            $customer->customer_properties()->delete();
            $customer->notes()->delete();
            $customer->customer_vehicles()->delete();
            $customer->customer_products()->delete();
            $customer->physical_address()->delete();
            $customer->delete();
            // $customer->customer_other_details()->delete();
        }
        return redirect()->back()->with('success','record deleted successfully...!');
    }

    public function customerUpdate(Request $request , $id){
        $customer = Customer::findOrFail($id);
        if ($customer) {
            $customer->update([
                'cus_or_lead' => $request->input('cus_or_lead'),
                'account_name' => $request->input('account_name'),
                'eft' => $request->input('eft'),
                'cus_type' => $request->input('cus_type'),
                'status' => $request->input('status'),
                'referral_src' => $request->input('refferal_src'),
                'email' => $request->input('email'),

            ]);
        }
    }

    // for export
    public function export()
    {
        return Excel::download(new CustomerExport, 'customers.xlsx');
    }

      // for import
      public function import()
      {
        Excel::import(new CustomerImport, request()->file('file'));
        return redirect('/customer')->with('message', 'Data Import');  
      }
}
