<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeadInfoController extends Controller
{
    
    public function create(){
        return view('lead-info.create');
    }
}
