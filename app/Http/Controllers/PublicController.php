<?php

namespace App\Http\Controllers;

class PublicController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function siege()
    {
        return view('siege');
    }

    public function annexe()
    {
        return view('annexe');
    }

    public function contact()
    {
        return view('contact');
    }
}
