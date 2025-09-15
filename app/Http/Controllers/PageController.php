<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function main()
    {
        return view('main');
    }
    public function about()
    {
        return view('about');
    }
    public function service()
    {
        return view('service');
    }
    public function menu()
    {
        return view('menu');
    }
    public function contact()
    {
        return view('contact');
    }
    public function reservation()
    {
        return view('reservation');
    }
    public function our_team()
    {
        return view('our_team');
    }
    public function testimonial()
    {
        return view('testimonial');
    }
}
