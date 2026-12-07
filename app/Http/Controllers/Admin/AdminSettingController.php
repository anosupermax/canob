<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->keyBy('key');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_phone' => ['nullable', 'string', 'max:50'],
            'site_whatsapp' => ['nullable', 'string', 'max:50'],
            'site_email' => ['nullable', 'email', 'max:255'],
            'site_address' => ['nullable', 'string', 'max:500'],
            'site_business_hours' => ['nullable', 'string', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_tiktok' => ['nullable', 'url', 'max:255'],
            'social_youtube' => ['nullable', 'url', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            SiteSetting::set($key, $value, str_starts_with($key, 'social_') ? 'social' : 'contact');
        }

        return back()->with('success', 'Settings updated successfully.');
    }
}
