<?php

namespace App\Http\Controllers;
use App\Models\AddTeam_Member;
use App\Models\PayRuns;


use Illuminate\Http\Request;

class PayRunController extends Controller
{
    

    public function store(Request $request)
    {
        // Validate the request data
        $request->validate([
            'hours' => 'required|numeric',
            'hourly_rate' => 'required|numeric',
            'base_salary' => 'required|numeric',
            'over_time_hours' => 'required|numeric',
            'over_time_rate' => 'required|numeric',
            'total_over_amount' => 'required|numeric',
            'bonus_comm' => 'nullable|numeric',
            'flat_rate' => 'nullable|numeric',
            'gift' => 'nullable|numeric',
            'allowances' => 'nullable|numeric',
            'gross_salary' => 'nullable|numeric',
            'insurance' => 'nullable|numeric',
            'other_deductions' => 'nullable|numeric',
            'payout_w' => 'required|numeric',
            'income_tax' => 'required|numeric',
            'net_pay_out_w' => 'required|numeric',
            'Duration' => 'required',

        ]);

        // Get the team member
        $member = AddTeam_Member::findOrFail($request->input('team_member_id'));

        // Create a new PayRun record
        PayRuns::create([
            'team_member_id' => $member->id,
            'user_id' => $member->user_id,
            'total_hours_work' => $request->input('hours'),
            'hourly_rate' => $request->input('hourly_rate'),
            'base_salary' => $request->input('base_salary'),
            'over_time_hours' => $request->input('over_time_hours'),
            'over_time_rate' => $request->input('over_time_rate'),
            'total_over_amount' => $request->input('total_over_amount'),
            'bonus_comm' => $request->input('bonus_comm'),
            'flat_rate' => $request->input('flat_rate'),
            'gift' => $request->input('gift'),
            'allowances' => $request->input('allowances'),
            'gross_salary' => $request->input('gross_salary'),
            'insurance' => $request->input('insurance'),
            'other_deductions' => $request->input('other_deductions'),
            'payout_w' => $request->input('payout_w'),
            'income_tax' => $request->input('income_tax'),
            'net_pay_out_w' => $request->input('net_pay_out_w'),
            'Duration' => $request->input('Duration'),
            
        ]);

        return redirect()->back()->with('message', 'Pay Run added successfully.');
    }

    public function destroy($id)
    {
        $payrun = PayRuns::find($id)->delete();
        return redirect()->back()->with('message', 'Pay Run Delete successfully.');

    }

}
