<?php

namespace App\Http\Controllers;
use App\Models\DriverDetail;
use App\Models\LienInfo;



use Illuminate\Http\Request;

class CutomerStoreController extends Controller
{
    

    public function driverDetailcreate($id){
        // $driverDetail = DriverDetail::findOrFail($id);
      
        $customerid = $id;

        return view('customer.customer-all-update.driver-create',compact('customerid'));
    }

    public function driverDetailStore(Request $request, $id)
    {
        // Validate the form data
        // dd($request);
        $request->validate([
            'customer_id' => 'required|integer',
            'driver_name' => 'required|string|max:70',
            'relationship' => 'nullable|string|max:70',
            'f_name' => 'nullable|string|max:70',
            'm_name' => 'nullable|string|max:70',
            'l_name' => 'nullable|string|max:70',
            'email' => 'nullable|email|max:70',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|string|max:70',
            'dob' => 'nullable|date',
            'ss_no' => 'nullable|string|max:30',
            'id_no' => 'nullable|string|max:30',
            'id_type' => 'nullable|string|max:70',
            'employer_or_bsn_name' => 'nullable|string', // Adjust the validation rules as needed
            'type_of_bsn_or_work' => 'nullable|string', // Adjust the validation rules as needed
            'ein' => 'nullable|string|max:50', // Adjust the validation rules as needed
            'bsn_or_work_phone' => 'nullable|string', // Adjust the validation rules as needed
        ]);

        // Create a new DriverDetail record
        $driverDetail = new DriverDetail([
            'customer_id' => $request->input('customer_id'),
            'driver_name' => $request->input('driver_name'),
            'relationship' => $request->input('relationship'),
            'f_name' => $request->input('f_name'),
            'm_name' => $request->input('m_name'),
            'l_name' => $request->input('l_name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'gender' => $request->input('gender'),
            'dob' => $request->input('dob'),
            'ss_no' => $request->input('ss_no'),
            'id_no' => $request->input('id_no'),
            'id_type' => $request->input('id_type'),
            'employer_or_bsn_name' => $request->input('employer_or_bsn_name'),
            'type_of_bsn_or_work' => $request->input('type_of_bsn_or_work'),
            'ein' => $request->input('ein'),
            'bsn_or_work_phone' => $request->input('bsn_or_work_phone'),
        ]);

        // Save the record
        $driverDetail->save();

        return redirect()->route('customer.show', $id)->with('success', 'Driver details added successfully');

    }

    public function customerLienCreate($id){
        // $driverDetail = DriverDetail::findOrFail($id);
      
        $customerid = $id;

        return view('customer.customer-all-update.lien-create',compact('customerid'));
    }


    public function customerLienStore(Request $request, $id)
    {
        // Validate the form data
        $request->validate([
            'customer_id' => 'required|integer',
            'item_no' => 'nullable|string|max:100', // Adjust the validation rules as needed
            'account' => 'nullable|string|max:100', // Adjust the validation rules as needed
            'address' => 'nullable|string', // Adjust the validation rules as needed
            'city' => 'nullable|string|max:100', // Adjust the validation rules as needed
            'state' => 'nullable|string|max:100', // Adjust the validation rules as needed
            'zip' => 'nullable|string|max:100', // Adjust the validation rules as needed
            'contact_name' => 'nullable|string|max:70', // Adjust the validation rules as needed
            'phone_no' => 'nullable|string|max:20', // Adjust the validation rules as needed
            'email' => 'nullable|email|max:100', // Adjust the validation rules as needed
        ]);

        // Create a new LienInfo record
        $lienInfo = new LienInfo([
            'customer_id' => $request->input('customer_id'),
            'item_no' => $request->input('item_no'),
            'account' => $request->input('account'),
            'address' => $request->input('address'),
            'city' => $request->input('city'),
            'state' => $request->input('state'),
            'zip' => $request->input('zip'),
            'contact_name' => $request->input('contact_name'),
            'phone_no' => $request->input('phone_no'),
            'email' => $request->input('email'),
        ]);

        // Save the record
        $lienInfo->save();

        return redirect()->route('customer.show', $id)->with('success', 'Lien details added successfully');
    }


}
