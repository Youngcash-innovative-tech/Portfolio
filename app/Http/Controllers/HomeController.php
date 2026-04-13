<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\About;
use App\Models\BrandDesign;
use App\Models\Logo;
use App\Models\Testimonial;
use App\Models\Contact;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        return view('welcome', compact('hero',), [
            'hero'         => Hero::where('is_active', 1)->first(),
            'about'        => About::where('is_active', 1)->first(),
            'brandDesigns' => BrandDesign::where('is_active', 1)->get(),
            'logos'        => Logo::where('is_active', 1)->get(),
            'testimonials' => Testimonial::where('is_active', 1)->get(),
        ]);
    }
}
