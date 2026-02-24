<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('public.home');
    }

    public function siege()
    {
        return view('sites.siege');
    }

    public function annexe()
    {
        return view('sites.annexe');
    }
}
