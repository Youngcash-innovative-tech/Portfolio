<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\BrandDesign;
use App\Models\Logo;
use App\Models\Flyer;
use App\Models\Testimonial;
use App\Models\Footer;
use App\Models\NewDesign;
use App\Models\About;
use App\Models\Contact;
use App\Models\EventFlyer;
use Illuminate\Http\Request;



class FrontendController extends Controller
{
    /**
     * Home page
     */
    public function home()
    {
        $hero=Hero::where('is_active', true)->first();
        $brandDesigns=BrandDesign::where('is_active', true)->latest()->get();
        $logo=Logo::where('is_active', true)->latest()->get();
        $testimonial=Testimonial::where('is_active', true)->latest()->get();
        $footer=Footer::first();
        $flyer=Flyer::where('is_active', true)->latest()->get();
        $contact = Contact::first();
        $about=About::where('is_active', 1)->first();
        $newDesigns=NewDesign::where('is_active', true)->get();
        $eventFlyer=EventFlyer::where('is_active',true)->get();
        return view('welcome' , compact('hero', 'brandDesigns', 'logo', 'testimonial', 'footer', 'about', 'newDesigns', 'contact','eventFlyer','logo','flyer'));
    }




    /**
     * Portfolio page
     */
    public function portfolio()
    {


    }

    /**
     * Contact page
     */
    public function contact()
    {
        return view('frontend.contact', [
            'footer' => Footer::first(),
        ]);
    }
 
}
