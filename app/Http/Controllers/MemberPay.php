<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimeSheet;
use App\Models\AddTeam_Member;

class MemberPay extends Controller
{
    public function MembersPay($id,Request $request){

        if ($request->has('dateFrom') && $request->has('dateTo')) {
            // Get the date range from the request
            $dateFrom = $request->input('dateFrom');
            $dateTo = $request->input('dateTo');

            $log = TimeSheet::where('member_id', $id)
            ->whereBetween('Date', [$dateFrom, $dateTo])
            ->get();

        } 
        else {

            $log = TimeSheet::where('member_id', $id)->get();
        }

       
        
        $member = AddTeam_Member::findOrFail($id);
        // $log = TimeSheet::where('member_id', $id)->get();

        $Hours = $log->sum('Hours');



        return view('projectManagement/pay.paySheet', compact('id','Hours','member'));
    }

    public function MembersPay2($id,Request $request){

        if ($request->has('dateFrom') && $request->has('dateTo')) {
            // Get the date range from the request
            $dateFrom = $request->input('dateFrom');
            $dateTo = $request->input('dateTo');

            $log = TimeSheet::where('member_id', $id)
            ->whereBetween('Date', [$dateFrom, $dateTo])
            ->get();

        } 
        else {

            $log = TimeSheet::where('member_id', $id)->get();
        }

       
        
        $member = AddTeam_Member::findOrFail($id);
        // $log = TimeSheet::where('member_id', $id)->get();

        $Hours = $log->sum('Hours');



        return view('projectManagement/pay.paySheet2', compact('id','Hours','member'));
    }

    public function MasterPay(Request $request){

        if ($request->has('dateFrom') && $request->has('dateTo')) {
            // Get the date range from the request
            $dateFrom = $request->input('dateFrom');
            $dateTo = $request->input('dateTo');

            $logs = TimeSheet::whereBetween('Date', [$dateFrom, $dateTo])
            ->get();

        } 
        else {

            $logs = TimeSheet::all(); 
        }

        $members = AddTeam_Member::all(); 

        return view('projectManagement/pay.masterPay', compact('logs','members'));
    }

}
