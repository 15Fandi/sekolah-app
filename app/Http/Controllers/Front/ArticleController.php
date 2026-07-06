<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::where('status', 'published')
            ->latest()
            ->paginate(9);

        return view(
            'pages.articles',
            compact('articles')
        );
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view(
            'pages.article-detail',
            compact('article')
        );
    }
}