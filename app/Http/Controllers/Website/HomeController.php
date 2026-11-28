<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\GymSetting;
use App\Models\MembershipPlan;
use App\Models\Program;
use App\Models\Testimonial;
use App\Models\Trainer;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = GymSetting::current();
        $facilities = Facility::visible()->take(4)->get();
        $programs = Program::visible()->take(4)->get();
        $plans = MembershipPlan::visible()->take(4)->get();
        $trainers = Trainer::visible()->take(3)->get();
        $testimonials = $settings->show_testimonials ? Testimonial::visible()->take(3)->get() : collect();
        $faqs = Faq::visible()->take(5)->get();

        return view('website.home', compact(
            'settings',
            'facilities',
            'programs',
            'plans',
            'trainers',
            'testimonials',
            'faqs'
        ));
    }
}
