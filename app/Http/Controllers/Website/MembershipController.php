<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\GymSetting;
use App\Models\MembershipPlan;
use Illuminate\View\View;

class MembershipController extends Controller
{
    public function index(): View
    {
        $settings = GymSetting::current();
        $plans = MembershipPlan::visible()->get();
        $faqs = Faq::visible()->get();

        return view('website.membership', compact('settings', 'plans', 'faqs'));
    }
}
