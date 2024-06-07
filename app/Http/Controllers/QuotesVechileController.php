<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuotesVechileController extends Controller
{

    public function part1(){
        return view('vehicle_quotes.part1');
    }

    // part 1 sab ka
    public function Auto1(){
        return view('vehicle_quotes/auto.part1');
    }
    public function Auto2(){
        return view('vehicle_quotes/auto.part2');
    }

    // boat
    public function Boat1(){
        return view('vehicle_quotes/Boat.part1');
    }
    public function Boat2(){
        return view('vehicle_quotes/Boat.part2');
    }

    public function obama1(){
        return "nice umair";
    }


    public function Motorcycle1(){
        return view('vehicle_quotes/Motorcycle.part1');
    }
    public function Motor1(){
        return view('vehicle_quotes/Motor.part1');
    }
    public function Travel1(){
        return view('vehicle_quotes/Travel.part1');
    }
    // part 1 end 

    public function part4(){
        return view('vehicle_quotes.part4');
    }
    
    public function step1(){
        return view('vehicle_quotes.step1');
    }

    public function step2(){
        return view('vehicle_quotes.step2');
    }

    public function step3(){
        return view('vehicle_quotes.step3');
    }

    public function step4(){
        return view('vehicle_quotes.step4');
    }



}
