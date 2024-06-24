<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NonMedicalProposal extends Controller
{
    public function NonMedical(){
        return view('ali.NonMedical');
    }
}
