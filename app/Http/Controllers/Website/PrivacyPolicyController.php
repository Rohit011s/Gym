<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\GymSetting;
use Illuminate\View\View;

class PrivacyPolicyController extends Controller
{
    public function index(): View
    {
        $settings = GymSetting::current();

        return view('website.privacy-policy', compact('settings'));
    }
}
