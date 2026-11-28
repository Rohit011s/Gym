<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\GymSetting;
use App\Models\Trainer;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $settings = GymSetting::current();
        $facilities = Facility::visible()->get();
        $trainers = Trainer::visible()->get();

        return view('website.about', compact('settings', 'facilities', 'trainers'));
    }
}
