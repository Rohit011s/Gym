<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Models\GymSetting;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $settings = GymSetting::current();
        $images = GalleryImage::approved()->get();
        $categories = $images->pluck('category')->unique()->values();

        return view('website.gallery', compact('settings', 'images', 'categories'));
    }
}
