<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Get application settings
     */
    public function index()
    {
        $setting = Setting::first();

        if (!$setting) {
            return response()->json([
                'settings' => [
                    'site_name' => 'Tower BTS Management System',
                    'email' => null,
                    'address' => null,
                    'phone' => null,
                    'description' => null,
                    'logo' => null,
                ],
            ]);
        }

        return response()->json([
            'settings' => [
                'site_name' => $setting->site_name,
                'email' => $setting->email,
                'address' => $setting->address,
                'phone' => $setting->phone,
                'description' => $setting->desc,
                'logo' => $setting->logo ? Storage::url($setting->logo) : null,
            ],
        ]);
    }
}
