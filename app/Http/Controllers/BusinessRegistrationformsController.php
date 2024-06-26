<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SoleProprietor;

class BusinessRegistrationformsController extends Controller
{
    public function SoleProprietor(){
        return view('ali.SoleProprietor');
    }
    
    public function SoleProprietorList(){
        $data = SoleProprietor::all();
        return view('ali.SoloList', compact('data'));
    }

 
    
    public function SoleProprietorStore(Request $request){
        // dd($request);
        // Validate the incoming request data
        $request->validate([
            'business_name' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'telephone' => 'nullable|string|max:255',
            'cell_phone' => 'nullable|string|max:255',
            // Add other validation rules as needed
        ]);

        // Create a new SoleProprietor record
        SoleProprietor::create($request->all());

        // Redirect back to the form with a success message
        return redirect()->route('SoleProprietor.new')->with('message', 'Form submitted successfully.');
    }

    
    public function Partnership(){
        return view('ali.Partnership');
    }
    
    public function AOP(){
        return view('ali.AOP');
    }
    
    public function SECP(){
        return view('ali.SECP');
    }
}
