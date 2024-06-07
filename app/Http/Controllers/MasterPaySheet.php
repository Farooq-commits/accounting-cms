<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AddTeam_Member;
use App\Models\Rate;
use App\Models\Pay_Period;

class MasterPaySheet extends Controller
{
    public function MasterPaySheet()
{
    $addTeamMembers = AddTeam_Member::all();
    $Pay_Period = Pay_Period::all();
    
    // Loop through each team member to retrieve their rate
    foreach ($addTeamMembers as $teamMember) {
        $rate = Rate::where('add_team_member_id', $teamMember->id)->first();
        // Add the rate to the team member object
        $teamMember->rate = $rate;
    }
    
    return view('ali.MasterPaySheet', compact('addTeamMembers', 'Pay_Period'));
}

}
