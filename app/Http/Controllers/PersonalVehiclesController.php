<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PersonalVehiclesController extends Controller
{
    public function Auto(){
        return view('ali.part1');
    }

    public function AutoPartTwo(){
        return view('ali.part2');
    }

    public function AutoPartThree(){
        return view('ali.part3');
    }

    public function BoatPartOne(){
        return view('ali.BoatPartOne');
    }

    public function TravelTrailerPartOne(){
        return view('ali.TravelTrailerPartOne');
    }

    public function MotorHomePartOne(){
        return view('ali.MotorHomePartOne');
    }
    
    public function MotorCyclePartOne(){
        return view('ali.MotorCyclePartOne');
    }
    
    public function AutoPartOne(){
        return view('ali.AutoPartOne');
    }
    
    public function AutoCyclePartOne(){
        return view('ali.AutoCyclePartOne');
    }
}