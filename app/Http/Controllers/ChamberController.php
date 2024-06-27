<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChamberController extends Controller
{
    public function Federal(){
        return view('chamber.federal');
    }
    
    public function Karachi(){
        return view('chamber.karachi');
    }
    
    public function Lahore(){
        return view('chamber.lahore');
    }
    
    public function Pishawar(){
        return view('chamber.pishawar');
    }
    
    public function Quetta(){
        return view('chamber.quetta');
    }
}
