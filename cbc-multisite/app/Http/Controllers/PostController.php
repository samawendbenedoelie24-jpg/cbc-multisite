<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Afficher le fil d'actualité (page d'accueil)
     */
    public function feed()
    {
        return view('public.home');
    }

    /**
     * Créer un nouveau post
     */
    public function store(Request $request)
    {
        // À implémenter
    }
}
