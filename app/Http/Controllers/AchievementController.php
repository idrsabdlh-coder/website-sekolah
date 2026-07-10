<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController
{
    // Tambahkan (Request $request) untuk memaksa PHP mengenali struktur method yang baru
    public function index(Request $request)
    {
        $achievements = class_exists(\App\Models\Achievement::class)
            ? Achievement::latest()->get()
            : collect();

        return view('prestasi', compact('achievements'));
    }
}