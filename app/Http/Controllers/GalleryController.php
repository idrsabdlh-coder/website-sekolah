<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem; 
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        // Mengambil data terbaru dan mengelompokkannya berdasarkan nama album
        $albums = GalleryItem::latest()->get()->groupBy('album');

        return view('galeri', compact('albums'));
    }
}