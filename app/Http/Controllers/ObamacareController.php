<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ObamacareController extends Controller
{
    public function obama1(){
        return view('quotes_forms/obamaCare.first');
    }
    
    public function obamaIncome(){
        return view('quotes_forms/obamaCare.income');
    }
    
    public function obamaAdditional(){
        return view('quotes_forms/obamaCare.additional');
    }

    public function obamaAgreements(){
        return view('quotes_forms/obamaCare.agreements');
    }
}
