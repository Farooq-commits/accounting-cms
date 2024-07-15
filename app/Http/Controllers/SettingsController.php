<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = $request->input('settings', []);
        foreach ($settings as $name => $enabled) {
            Setting::where('name', $name)->update(['enabled' => (bool) $enabled]);
        }
        return redirect()->back()->with('message', 'Settings updated successfully.');
    }
}
