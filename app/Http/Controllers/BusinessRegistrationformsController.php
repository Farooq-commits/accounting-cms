<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BusinessRegistrationformsController extends Controller
{
    public function SoleProprietor(){
        return view('ali.SoleProprietor');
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
