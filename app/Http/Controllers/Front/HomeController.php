<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $doctors = Doctor::latest()
            ->take(6)
            ->get();

        $articles = Article::where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        return view('pages.home', compact(
            'doctors',
            'articles'
        ));
    }
}