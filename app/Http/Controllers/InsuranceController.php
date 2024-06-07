<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InsuranceController extends Controller
{
    public function Brokerage(){
        return view('insurance.Brokerage');
    }
    
    public function Life(){
        return view('insurance.life');
    }

    public function FullApplication(){
        return view('insurance.full_application');
    }
    
    public function FullApplication2(){
        return view('insurance.full_application2');
    }

    public function Express(){
        return view('insurance.express');
    }
    
    public function Accum(){
        return view('insurance.accumUL');
    }
    
    public function Accum_application(){
        return view('insurance.accumUl_application');
    }
    
    public function Children(){
        return view('insurance.children');
    }

    public function Living(){
        return view('insurance.living');
    }
    
    public function Icome(){
        return view('insurance.income');
    }
}
