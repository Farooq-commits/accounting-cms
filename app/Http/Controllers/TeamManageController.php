<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeamManageController extends Controller
{
    public function Member(){
        return view('team manage.memberAdd');
    }
}
