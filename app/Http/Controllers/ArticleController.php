<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::where('is_published', true)->latest('published_at')->paginate(9);
        return view('blog.index', compact('articles'));
    }

    public function show(string $slug)
    {
        $article = Article::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $related = Article::where('id', '!=', $article->id)->where('is_published', true)->take(3)->get();
        return view('blog.show', compact('article', 'related'));
    }
}
