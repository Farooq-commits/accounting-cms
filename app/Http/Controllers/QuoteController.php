<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InsuredInfo;



class QuoteController extends Controller
{
    // on cms design

    // new start
    public function quotesSelect(){
        return view('quotes2.select');
    }







    // new end

    public function Quotes(){
        return view('quotes.quotes');
    }
    
    public function Quotes2(){
        return view('quotes.quotes2');
    }
    
    public function Quote(){
        return view('quotes.vehicle2');
    }

    public function Quote2(){
        return view('quotes.part2');
    }

    public function Quotes3(){
        return view('quotes.quotes3');
    }

    public function Quotes3Indi(){
        return view('quotes.quotes3Individual');
    }
    
    
    public function Motor3(Request $request){
        return view('quotes/Motor.motor');
    }

    public function Boat3(Request $request){
        return view('quotes/Boat.3');
    }

    public function Auto3(Request $request){
        return view('quotes/auto.additional');
    }

    public function Travel3(Request $request){
        return view('quotes/Travel.3');
    }

    public function CommercialVehicle3(Request $request){
        return view('quotes/commercialVehicle.3');
    }

    public function CommercialTrailer3(Request $request){
        return view('quotes/commercialTrailer.3');
    }

    public function QuoteStore(Request $request)
    {
        // Validate the request data
        $validatedData = $this->validate($request, [
            'individualOrCommercial' => 'required|string',
            'product1' => 'nullable|string',
            'product2' => 'nullable|string',
            'firstname' => 'nullable|string',
            'middleInitial' => 'nullable|string',
            'lastname' => 'nullable|string',
            'suffix' => 'nullable|string',
            'maritalStatus' => 'nullable|string',
            'dateOfBirth' => 'nullable|date',
            'gender' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'homeAddress' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'zipCode' => 'nullable|string',
            'mailingSameAsHome' => 'nullable|string',
            'mailingAddress' => 'nullable|string',
            'mailingCity' => 'nullable|string',
            'mailingState' => 'nullable|string',
            'mailingZipCode' => 'nullable|string',
            'recentMove' => 'nullable|string',
            'priorMailingAddress' => 'nullable|string',
            'priorCity' => 'nullable|string',
            'priorState' => 'nullable|string',
            'priorZipCode' => 'nullable|string',
        ]);

        // Create a new instance of the InsuredInfo model and fill it with the validated data
        $insuredInfo = new InsuredInfo($validatedData);

        // Save the filled model instance to the database
        $insuredInfo->save();

        // You can add a success flash message or redirect the user to a success page
        return redirect()->route('Quote.create')->with('success', 'Quote information saved successfully!');
    }

    public function Vehicle2(Request $request){
        return view('quotes.part2Vehicle');
    }

    public function Vehicle3(Request $request){
        return view('quotes.part3Vehicle');
    }

    public function Vehicle4(Request $request){
        return view('quotes.part4Vehicle');
    }

    // commercial vehicle
    public function CommercialVehicle2(Request $request){
        return view('quotes/commercialVehicle.part2');
    }

  

   
    
    public function Boat2(Request $request){
        return view('quotes/Boat.part2');
    }

    // public function Boat3(Request $request){
    //     return view('quotes/Boat.part3');
    // }
    
    public function Motor2(Request $request){
        return view('quotes/Motor.part2');
    }
    
    public function Travel2(Request $request){
        return view('quotes/Travel.part2');
    }
    
   

}
