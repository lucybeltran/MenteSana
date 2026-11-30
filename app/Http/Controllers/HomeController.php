<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Professional;
use App\Models\Specialty;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'professionals' => Professional::where('verification_status', 'approved')->where('is_active', true)->count(),
        ];

        $specialties = Specialty::where('is_active', true)->orderBy('name')->get();

        $featuredProfessionals = Professional::with(['specialties', 'city'])
            ->where('verification_status', 'approved')
            ->where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        $recentArticles = Article::where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('home', compact('stats', 'specialties', 'featuredProfessionals', 'recentArticles'));
    }
}
