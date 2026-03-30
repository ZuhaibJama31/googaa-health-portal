<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Cache::get('centre_settings', []);
        return view('admin.settings', compact('settings'));
    }
    public function update(Request $request)
    {
        $existing = Cache::get('centre_settings', []);
        $new      = array_merge($existing, $request->except(['_token','_method','section']));
        Cache::forever('centre_settings', $new);
        return redirect()->back()->with('success','Settings saved.');
    }
}