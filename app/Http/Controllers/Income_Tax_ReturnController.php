<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AddTeam_Member;


class Income_Tax_ReturnController extends Controller
{
    public function index($id){
        $teamMember = AddTeam_Member::findOrFail($id);
        return view('ali.Income_Tac_Return', compact('teamMember'));
    }
}
