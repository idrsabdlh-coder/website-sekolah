<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    public function show()
    {
        $page = Page::where('slug', 'profil-sekolah')->first();
        return view('profil', compact('page'));
    }

    public function sejarah()
    {
        return view('profil.sejarah');
    }

    public function visiMisi()
    {
        return view('profil.visi-misi');
    }

    public function fasilitas()
    {
        return view('profil.fasilitas');
    }

    public function fasilitasPerpustakaan()
    {
        return view('profil.fasilitas.perpustakaan');
    }

    public function fasilitasGuru()
    {
        return view('profil.fasilitas.guru');
    }

    public function fasilitasBeasiswa()
    {
        return view('profil.fasilitas.beasiswa');
    }

    public function fasilitasLab()
    {
        return view('profil.fasilitas.lab');
    }
}