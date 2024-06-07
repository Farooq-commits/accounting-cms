<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MedicareController extends Controller
{
    
    public function medicare1(){
        return view('quotes_forms/medicare.first');
    }
}
