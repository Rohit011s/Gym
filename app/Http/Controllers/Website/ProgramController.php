<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\GymSetting;
use App\Models\Program;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $settings = GymSetting::current();
        $programs = Program::visible()->get();

        return view('website.programs.index', compact('settings', 'programs'));
    }

    public function show(string $slug): View
    {
        $settings = GymSetting::current();
        $program = Program::where('slug', $slug)->where('is_visible', true)->firstOrFail();
        $otherPrograms = Program::visible()->where('id', '!=', $program->id)->take(3)->get();

        return view('website.programs.show', compact('settings', 'program', 'otherPrograms'));
    }
}
