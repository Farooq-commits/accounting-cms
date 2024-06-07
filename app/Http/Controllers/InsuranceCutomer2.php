<?php

namespace App\Http\Controllers;

use App\Models\InsuranceCustomer2Model;
use Illuminate\Http\Request;


class InsuranceCutomer2 extends Controller
{
    public function InsuranceCutomer2View(){
        return view('ali.InsuranceCutomer2View');
    }
    
    public function InsuranceCutomer2(){
        $InsuranceCustomer2 = InsuranceCustomer2Model::all();
        return view('ali.customer_two',compact('InsuranceCustomer2'));
    }

    public function InsuranceCutomer2Post(Request $request){
        
        // Create a new instance of the model
        $insuranceCustomer = new InsuranceCustomer2Model;
    
        // Assign request data to model attributes
        $insuranceCustomer->policy_status = $request->policy_status;
        $insuranceCustomer->autopay = $request->autopay;
        $insuranceCustomer->next_due_date = $request->next_due_date;
        $insuranceCustomer->amount_due = $request->amount_due;
        $insuranceCustomer->carrier = $request->carrier;
        $insuranceCustomer->policy_number = $request->policy_number;
        $insuranceCustomer->dob = $request->dob;
        $insuranceCustomer->type_of_id = $request->type_of_id;
        $insuranceCustomer->dl_id = $request->dl_id;
        $insuranceCustomer->ssn = $request->ssn;
        $insuranceCustomer->zip = $request->zip;
        $insuranceCustomer->first_name = $request->first_name;
        $insuranceCustomer->middle_name = $request->middle_name;
        $insuranceCustomer->last_name = $request->last_name;
        $insuranceCustomer->phone = $request->phone;
        $insuranceCustomer->email = $request->email;
        $insuranceCustomer->effective_date = $request->effective_date;
        $insuranceCustomer->expiration_date = $request->expiration_date;
        $insuranceCustomer->term = $request->term;
        $insuranceCustomer->base_premium = $request->base_premium;
        $insuranceCustomer->state_fee = $request->state_fee;
        $insuranceCustomer->policy_fee = $request->policy_fee;
        $insuranceCustomer->roadside_assistance_fee = $request->roadside_assistance_fee;
        $insuranceCustomer->sr22 = $request->sr22;
        $insuranceCustomer->other_fee = $request->other_fee;
        $insuranceCustomer->total_premium = $request->total_premium;
        $insuranceCustomer->annual_premium = $request->annual_premium;
        $insuranceCustomer->insured_items = $request->insured_items;
        $insuranceCustomer->insured_drivers = $request->insured_drivers;
        $insuranceCustomer->excluded_drivers = $request->excluded_drivers;
        $insuranceCustomer->lien = $request->lien;
    
        // Save the model to the database
        $insuranceCustomer->save();
    
        // Optionally, you can redirect the user after saving the data
        return redirect()->back()->with('success', 'Insurance customer data has been saved successfully.');
    }


    public function InsuranceCutomer2Search(Request $request){
        $searchQuery = $request->input('search_query');

        // Perform search query
        $InsuranceCustomer2 = InsuranceCustomer2Model::where('phone', 'like', '%' . $searchQuery . '%')
        ->orWhere('email', 'like', '%' . $searchQuery . '%')
        ->orWhere('phone', 'like', '%' . $searchQuery . '%')
        ->orWhere('policy_number', 'like', '%' . $searchQuery . '%')
        ->orWhere('first_name', 'like', '%' . $searchQuery . '%')
        ->orWhere('middle_name', 'like', '%' . $searchQuery . '%')
        ->orWhere('last_name', 'like', '%' . $searchQuery . '%')
        // Add more fields to search here using additional orWhere clauses
        ->get();
        
        return view('ali.InsuranceCutomer2Search', compact('InsuranceCustomer2'));
    }

    
}
