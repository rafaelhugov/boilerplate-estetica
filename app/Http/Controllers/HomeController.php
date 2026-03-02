<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Section;
use App\Models\Service;
use App\Models\Transformation;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Setting::first() ?? new Setting();

        // Key sections by slug for easy access in Blade
        $sections = Section::where('is_visible', true)->get()->keyBy('slug');

        $services = Service::orderBy('order')->get();
        $transformations = Transformation::latest()->get();

        return view('welcome', compact('settings', 'sections', 'services', 'transformations'));
    }
}
