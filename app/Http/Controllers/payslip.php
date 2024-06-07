<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AddTeam_Member;
use App\Models\PayRuns;



class payslip extends Controller
{
    public function payslip($id){

        // dd($id);
        // $Pay = PayRuns::where('team_member_id',$id )
        // ->get();
        // $teamMember = AddTeam_Member::findOrFail($id);


        $payRun = PayRuns::findOrFail($id);
        $memberId = $payRun->team_member_id;
        $teamMember = AddTeam_Member::findOrFail($memberId);

        return view('ali.Payslip-View',compact('teamMember','payRun'));
    }
}
