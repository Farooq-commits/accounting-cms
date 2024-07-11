<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AddTeam_Member;
use App\Models\TimeSheet;
use App\Models\PayRuns;



class PayRun extends Controller
{
    public function payRun($id){
        $data = TimeSheet::all(); 
        $member = AddTeam_Member::findOrFail($id);

        $Pay = PayRuns::where('team_member_id',$id )
        ->get();



        return view('ali.payRun',compact('member','data','Pay'));
    }


    public function payRun2($id){
        $data = TimeSheet::all(); 
        $member = AddTeam_Member::findOrFail($id);

        $Pay = PayRuns::where('team_member_id',$id )
        ->get();



        return view('ali.payRun2',compact('member','data','Pay'));
    }
}
