<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndividualTaxFormController extends Controller
{
    public function FBRTaxFilerInformation(){
        return view('ali.FBRTaxFilerInformation');
    }
}
