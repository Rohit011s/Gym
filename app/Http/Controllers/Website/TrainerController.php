<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\GymSetting;
use App\Models\Trainer;
use Illuminate\View\View;

class TrainerController extends Controller
{
    public function index(): View
    {
        $settings = GymSetting::current();
        $trainers = Trainer::visible()->get();

        return view('website.trainers', compact('settings', 'trainers'));
    }
}
