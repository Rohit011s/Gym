<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\GymSetting;
use Illuminate\View\View;

class ClassScheduleController extends Controller
{
    public function index(): View
    {
        $settings = GymSetting::current();

        if (! $settings->show_class_schedule) {
            abort(404, 'Class schedule is currently unavailable.');
        }

        return view('website.class-schedule', compact('settings'));
    }
}
