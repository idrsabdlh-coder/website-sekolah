@extends('layouts.app')
@section('title', 'Fasilitas & Keunggulan')
@section('content')

<div class="relative bg-emerald-800 text-white py-16 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <span class="inline-block bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4">Profil Sekolah</span>
        <h1 class="text-4xl font-extrabold">Fasilitas & Keunggulan</h1>
        <p class="text-white mt-3 text-sm max-w-xl mx-auto">Sarana dan prasarana terbaik untuk mendukung pembelajaran</p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 py-12">
    @php
    $fasilitas = [
        [
            'route' => 'profil.fasilitas.perpustakaan',
            'icon'  => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            'nama'  => 'Perpustakaan',
            'desc'  => 'Koleksi buku lengkap untuk mendukung proses belajar mengajar.',
        ],
        [
            'route' => 'profil.fasilitas.guru',
            'icon'  => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
            'nama'  => 'Guru Berpengalaman',
            'desc'  => 'Tenaga pengajar profesional dan berdedikasi tinggi.',
        ],
        [
            'route' => 'profil.fasilitas.beasiswa',
            'icon'  => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z',
            'nama'  => 'Beasiswa',
            'desc'  => 'Program beasiswa untuk siswa berprestasi dan kurang mampu.',
        ],
        [
            'route' => 'profil.fasilitas.lab',
            'icon'  => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
            'nama'  => 'Lab Komputer',
            'desc'  => 'Fasilitas komputer modern untuk mendukung pembelajaran digital.',
        ],
    ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($fasilitas as $item)
        <a href="{{ route($item['route']) }}" class="group bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:border-emerald-300 hover:shadow-md transition-all duration-300 flex items-start gap-5">
            <div class="w-14 h-14 bg-emerald-100 group-hover:bg-emerald-700 rounded-xl flex items-center justify-center text-emerald-700 group-hover:text-white shrink-0 transition-colors duration-300">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="font-bold text-gray-800 text-lg mb-1 group-hover:text-emerald-700 transition-colors">{{ $item['nama'] }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $item['desc'] }}</p>
                <span class="mt-3 inline-flex items-center gap-1 text-xs text-emerald-600 font-semibold">
                    Lihat Detail
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </span>
            </div>
        </a>
        @endforeach
    </div>
</div>

@endsection