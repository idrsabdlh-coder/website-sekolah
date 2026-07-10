<?php

namespace App\Http\Controllers;

use App\Models\Post; // 1. Pastikan mengimpor Model Post/Berita Anda
use Illuminate\Http\Request;

class HomeController
{
    public function index()
    {
        $posts = Post::whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('home', compact('posts'));
    }

}