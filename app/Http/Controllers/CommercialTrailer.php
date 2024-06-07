<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommercialTrailer extends Controller
{
    public function AutoHauler(){
        return view('ali.AutoHauler');
    }
    
    public function BottomDump(){
        return view('ali.BottomDump');
    }
    
    public function BulkCommodity(){
        return view('ali.BulkCommodity');
    }
    
    public function ConcessionTrailer(){
        return view('ali.ConcessionTrailer');
    }
    
    public function DryFreightTrailer(){
        return view('ali.DryFreightTrailer');
    }
    
    public function DumpBodyTrailer(){
        return view('ali.DumpBodyTrailer');
    }
    
    public function FlatbedTrailer(){
        return view('ali.FlatbedTrailer');
    }
    
    public function GooseneckTrailer(){
        return view('ali.GooseneckTrailer');
    }
    
    public function HorseTrailer(){
        return view('ali.HorseTrailer');
    }
    
    public function LivestockTrailer(){
        return view('ali.LivestockTrailer');
    }
    
    public function LoggingTrailer(){
        return view('ali.LoggingTrailer');
    }
    
    public function LowBoyTrailer(){
        return view('ali.LowBoyTrailer');
    }
    
    public function PoleTrailer(){
        return view('ali.PoleTrailer');
    }
    
    public function RefrigeratedDryFreight(){
        return view('ali.RefrigeratedDryFreight');
    }
    
    public function TankTrailer(){
        return view('ali.TankTrailer');
    }
    
    public function TiltTrailer(){
        return view('ali.TiltTrailer');
    }
    
    public function TravelTrailer(){
        return view('ali.TravelTrailer');
    }
    
    public function UtilityTrailer(){
        return view('ali.UtilityTrailer');
    }
    
    public function WedgeTrailer(){
        return view('ali.WedgeTrailer');
    }


}
