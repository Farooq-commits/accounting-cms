<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FreelancerController extends Controller
{
    public function Registration(){
        return view('freelancer.register');
    }
    
    public function PSEB(){
        return view('freelancer.psbe');
    }

    public function PSEBCompany(){
        return view('freelancer.psbeCompany');
    }

}
