<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaxFormController extends Controller
{
    

    public function create(){
        return view('tax_forms.taxForm');
    }

    public function taxFormStore(Request $request){

        $data = $request->all();

    return view('tax_forms.TaxForm2', compact('data'));
    }

    
    public function Employee(){
        return view('tax_forms.employee');
    }
    
    public function Accounting(){
        return view('tax_forms.Accounting');
    }
    
    public function Website(){
        return view('tax_forms.Website');
    }




}
