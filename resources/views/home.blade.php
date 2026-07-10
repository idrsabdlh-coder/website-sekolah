@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- TOP BAR --}}
<div class="bg-emerald-900 text-white text-xs py-2 hidden md:block">
    <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
        <div class="flex items-center gap-6">
            @if(get_setting('telepon'))
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                {{ get_setting('telepon') }}
            </span>
            @endif
            @if(get_setting('email'))
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                {{ get_setting('email') }}
            </span>
            @endif
        </div>
        <div class="flex items-center gap-3">
            @if(get_setting('facebook'))
            <a href="{{ get_setting('facebook') }}" target="_blank" class="hover:text-amber-400 transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
            </a>
            @endif
            @if(get_setting('instagram'))
            <a href="https://instagram.com/{{ get_setting('instagram') }}" target="_blank" class="hover:text-amber-400 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5" stroke-width="2"/><path stroke-width="2" d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line stroke-width="2" x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </a>
            @endif
            @if(get_setting('youtube'))
            <a href="{{ get_setting('youtube') }}" target="_blank" class="hover:text-amber-400 transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58z"/><polygon fill="white" points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"/></svg>
            </a>
            @endif
        </div>
    </div>
</div>

{{-- HERO FULLSCREEN --}}
<div class="hero-section relative min-h-[580px] flex items-center overflow-hidden">
    @if(get_setting('banner'))
        <img src="{{ asset('storage/' . get_setting('banner')) }}" alt="Banner" class="hero-bg absolute inset-0 w-full h-full object-cover">
    @else
        <img src="{{ asset('images/foto-sekolah.jpg') }}" alt="Banner" class="hero-bg absolute inset-0 w-full h-full object-cover">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-emerald-900/90 via-emerald-900/70 to-transparent"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-12 lg:px-20 py-20">
        <div class="max-w-xl space-y-6">

            <span class="hero-item inline-flex items-center gap-2 bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full shadow" style="animation-delay:0.1s">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                Selamat Datang
            </span>

            <h1 class="hero-item hero-title text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight" style="animation-delay:0.25s">
                {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }}
            </h1>

            <p class="hero-item text-emerald-100 text-base sm:text-lg leading-relaxed" style="animation-delay:0.4s">
                {{ get_setting('visi', 'Membentuk generasi yang beriman, berprestasi, dan berwawasan global.') }}
            </p>

            <div class="hero-item flex flex-col sm:flex-row gap-4 pt-2" style="animation-delay:0.55s">
                <a href="{{ route('ppdb.index') }}" class="btn-magnetic pulse-ring inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-400 text-emerald-950 font-bold px-8 py-3.5 rounded-xl shadow-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Daftar PPDB Online
                </a>
                <a href="{{ route('profil') }}" class="btn-magnetic inline-flex items-center justify-center gap-2 border-2 border-white text-white hover:bg-white/10 font-semibold px-8 py-3.5 rounded-xl transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Pelajari Profil Sekolah
                </a>
            </div>
        </div>
    </div>
</div>

{{-- STATS BAR --}}
@php
    $tahunBerdiriRaw = \App\Models\Setting::where('key', 'tahun_berdiri')->value('value');
    $statTahun = $tahunBerdiriRaw ? date('Y') - intval($tahunBerdiriRaw) : 40;
    $statTahunSuffix = $tahunBerdiriRaw ? '' : '+';
    $statPrestasiCount = \App\Models\Achievement::count();
    $statPrestasi = $statPrestasiCount ?: 50;
    $statPrestasiSuffix = $statPrestasiCount ? '' : '+';
    $statBeritaCount = \App\Models\Post::count();
    $statBerita = $statBeritaCount ?: 100;
    $statBeritaSuffix = $statBeritaCount ? '' : '+';
@endphp

<div class="bg-amber-500 text-emerald-950">
    <div class="max-w-7xl mx-auto px-4 py-5 grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
        <div class="stat-item flex flex-col items-center">
            <span class="text-2xl font-extrabold stat-counter" data-target="{{ $statTahun }}" data-suffix="{{ $statTahunSuffix }}">0{{ $statTahunSuffix }}</span>
            <span class="text-xs font-semibold uppercase tracking-wide mt-0.5">Tahun Berdiri</span>
        </div>
        <div class="stat-item flex flex-col items-center">
            <span class="text-2xl font-extrabold">{{ get_setting('akreditasi', 'A') }}</span>
            <span class="text-xs font-semibold uppercase tracking-wide mt-0.5">Akreditasi</span>
        </div>
        <div class="stat-item flex flex-col items-center">
            <span class="text-2xl font-extrabold stat-counter" data-target="{{ $statPrestasi }}" data-suffix="{{ $statPrestasiSuffix }}">0{{ $statPrestasiSuffix }}</span>
            <span class="text-xs font-semibold uppercase tracking-wide mt-0.5">Prestasi</span>
        </div>
        <div class="stat-item flex flex-col items-center">
            <span class="text-2xl font-extrabold stat-counter" data-target="{{ $statBerita }}" data-suffix="{{ $statBeritaSuffix }}">0{{ $statBeritaSuffix }}</span>
            <span class="text-xs font-semibold uppercase tracking-wide mt-0.5">Berita</span>
        </div>
    </div>
</div>

{{-- FITUR SEKOLAH --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <span class="text-amber-600 font-bold text-xs uppercase tracking-widest">Tentang Kami</span>
        <h2 class="text-3xl font-extrabold text-gray-900 mt-2">Fasilitas & Keunggulan</h2>
        <p class="text-gray-500 mt-2 text-sm max-w-xl mx-auto">Kami berkomitmen memberikan pendidikan terbaik dengan fasilitas lengkap dan tenaga pengajar berkompeten</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @php
        $features = [
            ['icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title' => 'Perpustakaan', 'desc' => 'Koleksi buku lengkap untuk mendukung proses belajar mengajar'],
            ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Guru Berpengalaman', 'desc' => 'Tenaga pengajar profesional dan berdedikasi tinggi'],
            ['icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'title' => 'Beasiswa', 'desc' => 'Program beasiswa untuk siswa berprestasi dan kurang mampu'],
            ['icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'title' => 'Lab Komputer', 'desc' => 'Fasilitas komputer modern untuk mendukung pembelajaran digital'],
        ];
        @endphp

          @foreach($features as $i => $feature)
        <a href="{{ route('profil.fasilitas') }}" class="reveal-on-scroll card-3d bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:border-emerald-200 hover:shadow-md transition duration-300 group text-center block" style="transition-delay:{{ $i * 0.1 }}s">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-700 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-emerald-700 group-hover:text-white transition duration-300 icon-wrap">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $feature['icon'] }}"/></svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">{{ $feature['title'] }}</h3>
            <p class="text-gray-500 text-sm leading-relaxed">{{ $feature['desc'] }}</p>
            <span class="mt-3 inline-flex items-center gap-1 text-xs text-emerald-600 font-semibold">
                Selengkapnya
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </span>
        </a>
        @endforeach
    </div>
</div>

{{-- SAMBUTAN KEPALA SEKOLAH --}}
<div class="bg-emerald-900 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="reveal-on-scroll bg-white rounded-2xl shadow-2xl p-8 md:p-12 grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10 items-center">
            <div class="flex flex-col items-center text-center">
                <div class="foto-kepala w-40 h-40 rounded-full border-4 border-emerald-600 overflow-hidden bg-emerald-50 flex items-center justify-center shadow-lg mb-4">
                    @if(get_setting('foto_kepala_sekolah'))
                        <img src="{{ asset('storage/' . get_setting('foto_kepala_sekolah')) }}" alt="Kepala Sekolah" class="w-full h-full object-cover">
                    @else
                        <svg class="w-20 h-20 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    @endif
                </div>
                <h4 class="font-bold text-gray-900 text-lg">{{ get_setting('kepala_sekolah', 'Kepala Sekolah') }}</h4>
                <p class="text-emerald-700 text-sm font-semibold mt-0.5">Kepala Sekolah</p>
                <p class="text-gray-500 text-xs mt-1">{{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }}</p>
            </div>
            <div class="md:col-span-2 space-y-4">
                <div class="flex items-center gap-3 mb-1">
                    <svg class="w-9 h-9 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    <h2 class="text-2xl font-extrabold text-gray-900">Sambutan Kepala Sekolah</h2>
                </div>
                <div class="text-gray-700 leading-relaxed prose prose-sm max-w-none">
                    {!! get_setting('sambutan', "Assalamu'alaikum Warahmatullahi Wabarakatuh. Puji syukur kita panjatkan kehadirat Allah SWT atas rahmat dan karunia-Nya. Selamat datang di official website resmi SMP Muhammadiyah 9 Jaten Karanganyar.") !!}
                </div>
                <a href="{{ route('profil') }}" class="inline-flex items-center gap-2 text-emerald-700 hover:text-emerald-800 font-bold text-sm transition mt-2">
                    Selengkapnya
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- BERITA TERBARU --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 mb-10">
        <div class="reveal-on-scroll">
            <span class="text-amber-600 font-bold text-xs uppercase tracking-widest">Informasi Terkini</span>
            <h2 class="text-3xl font-extrabold text-gray-900 mt-1">Berita & Pengumuman</h2>
            <p class="text-sm text-gray-500 mt-1">Ikuti terus agenda dan kabar terkini seputar kegiatan sekolah</p>
        </div>
        <a href="{{ route('berita.index') }}" class="btn-magnetic inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-sm shrink-0">
            Lihat Semua
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>

    @if($posts->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-gray-100 text-gray-500 shadow-sm">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            <p>Belum ada berita yang diterbitkan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($posts as $i => $post)
                <div class="reveal-on-scroll card-3d bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col" style="transition-delay:{{ $i * 0.12 }}s">
                    <div class="h-52 bg-gray-100 relative overflow-hidden">
                        @if($post->thumbnail)
                            <img src="{{ asset('storage/' . str_replace(['public/', 'storage/'], '', $post->thumbnail)) }}" alt="{{ $post->title }}" class="news-img w-full h-full object-cover transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-emerald-50">
                                <svg class="w-12 h-12 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 bg-emerald-700 text-white text-xs px-3 py-1 rounded-lg font-medium shadow">
                            {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                        </span>
                    </div>
                    <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                        <div>
                            <h3 class="font-bold text-gray-900 line-clamp-2 hover:text-emerald-700 transition text-base leading-snug">
                                <a href="{{ $post->source_url ?: route('berita.show', $post->slug) }}" @if($post->source_url) target="_blank" rel="noopener" @endif>{{ $post->title }}</a>
                            </h3>
                            <p class="text-gray-500 text-sm line-clamp-3 leading-relaxed mt-2">{!! strip_tags($post->body) !!}</p>
                        </div>
                        <a href="{{ $post->source_url ?: route('berita.show', $post->slug) }}" @if($post->source_url) target="_blank" rel="noopener" @endif class="inline-flex items-center gap-1.5 text-emerald-600 font-semibold text-sm hover:text-emerald-700 transition group">
                            Baca Selengkapnya
                            <svg class="w-4 h-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
@keyframes heroFadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes titlePulse {
    0%, 100% { color: #ffffff; text-shadow: 0 2px 20px rgba(255,255,255,0.2); }
    33%       { color: #fcd34d; text-shadow: 0 2px 20px rgba(252,211,77,0.4); }
    66%       { color: #6ee7b7; text-shadow: 0 2px 20px rgba(110,231,183,0.4); }
}
@keyframes pulseRing {
    0%   { transform: scale(1);   opacity: 0.7; }
    100% { transform: scale(1.8); opacity: 0; }
}
@keyframes particleDrift {
    0%   { transform: translateY(0) translateX(0) rotate(0deg);      opacity: 0.7; }
    100% { transform: translateY(-100px) translateX(30px) rotate(360deg); opacity: 0; }
}
@keyframes floatPhoto {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-8px); }
}
@keyframes iconPop {
    0%, 100% { transform: scale(1); }
    50%       { transform: scale(1.15); }
}
@keyframes statPop {
    0%   { opacity: 0; transform: scale(0.6) translateY(10px); }
    70%  { transform: scale(1.08) translateY(-2px); }
    100% { opacity: 1; transform: scale(1) translateY(0); }
}

/* Hero items — mulai dari opacity 0, animasi jalan otomatis */
.hero-item {
    opacity: 0;
    animation: heroFadeUp 0.8s cubic-bezier(.22,1,.36,1) forwards;
}

/* Judul sekolah — pakai color biasa, TIDAK pakai background-clip agar selalu tampil */
.hero-title {
    color: #ffffff;
    text-shadow: 0 2px 16px rgba(0,0,0,0.6);
    animation: heroFadeUp 0.8s cubic-bezier(.22,1,.36,1) forwards,
               titlePulse 7s ease-in-out 1s infinite;
}

/* Partikel hero */
.hero-particle {
    position: absolute;
    border-radius: 50%;
    background: rgba(251,191,36,0.8);
    pointer-events: none;
    animation: particleDrift linear infinite;
    z-index: 5;
}

/* Tombol magnetic */
.btn-magnetic {
    transition: transform 0.2s cubic-bezier(.22,1,.36,1), box-shadow 0.2s ease;
}

/* Pulse ring tombol PPDB */
.pulse-ring { position: relative; }
.pulse-ring::before {
    content: '';
    position: absolute;
    inset: -6px;
    border-radius: inherit;
    border: 2px solid rgba(251,191,36,0.7);
    animation: pulseRing 2s ease-out infinite;
    pointer-events: none;
}

/* Card 3D tilt */
.card-3d {
    transition: transform 0.35s cubic-bezier(.22,1,.36,1), box-shadow 0.35s ease;
    will-change: transform;
}
.card-3d:hover .news-img {
    transform: scale(1.06);
    transition: transform 0.4s ease;
}
.card-3d:hover .icon-wrap {
    animation: iconPop 0.4s ease;
}

/* Foto kepala sekolah melayang */
.foto-kepala {
    animation: floatPhoto 3.5s ease-in-out infinite;
}

/* Stat bar pop */
.stat-item {
    opacity: 0;
    transform: scale(0.6) translateY(10px);
}
.stat-item.popped {
    animation: statPop 0.6s cubic-bezier(.22,1,.36,1) forwards;
}

/* Scroll reveal */
.reveal-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.65s cubic-bezier(.22,1,.36,1),
                transform 0.65s cubic-bezier(.22,1,.36,1);
}
.reveal-on-scroll.revealed {
    opacity: 1;
    transform: translateY(0);
}

/* Parallax bg */
.hero-bg {
    transform: scale(1.08);
    will-change: transform;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* 1. Partikel hero */
    var hero = document.querySelector('.hero-section');
    if (hero) {
        for (var i = 0; i < 18; i++) {
            var p = document.createElement('span');
            p.className = 'hero-particle';
            var size = 3 + Math.random() * 6;
            p.style.left              = (Math.random() * 100) + '%';
            p.style.top               = (30 + Math.random() * 60) + '%';
            p.style.width             = size + 'px';
            p.style.height            = size + 'px';
            p.style.animationDuration = (3 + Math.random() * 5) + 's';
            p.style.animationDelay    = (Math.random() * 6) + 's';
            p.style.opacity           = (0.2 + Math.random() * 0.6);
            hero.appendChild(p);
        }
    }

    /* 2. Parallax hero background */
    var heroBg = document.querySelector('.hero-bg');
    if (heroBg) {
        window.addEventListener('scroll', function () {
            heroBg.style.transform = 'translateY(' + (window.scrollY * 0.25) + 'px) scale(1.1)';
        }, { passive: true });
    }

    /* 3. Stat counter + pop */
    function animateCounter(el) {
        var target = parseInt(el.dataset.target, 10);
        var suffix = el.dataset.suffix || '';
        if (isNaN(target)) return;
        var current = 0;
        var inc = target / (1400 / 16);
        var timer = setInterval(function () {
            current += inc;
            if (current >= target) {
                el.textContent = target + suffix;
                clearInterval(timer);
            } else {
                el.textContent = Math.floor(current) + suffix;
            }
        }, 16);
    }

    var statObs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry, i) {
            if (!entry.isIntersecting) return;
            var item = entry.target;
            setTimeout(function () {
                item.classList.add('popped');
                var ctr = item.querySelector('.stat-counter');
                if (ctr) animateCounter(ctr);
            }, i * 130);
            statObs.unobserve(item);
        });
    }, { threshold: 0.4 });
    document.querySelectorAll('.stat-item').forEach(function (el) { statObs.observe(el); });

    /* 4. Scroll reveal */
    var revealObs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry, i) {
            if (!entry.isIntersecting) return;
            var el    = entry.target;
            var extra = parseFloat(el.style.transitionDelay || '0') * 1000;
            setTimeout(function () { el.classList.add('revealed'); }, extra || i * 100);
            revealObs.unobserve(el);
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal-on-scroll').forEach(function (el) { revealObs.observe(el); });

    /* 5. 3D tilt card */
    document.querySelectorAll('.card-3d').forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
            var r = card.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width  - 0.5;
            var y = (e.clientY - r.top)  / r.height - 0.5;
            card.style.transform  = 'perspective(700px) rotateY(' + (x*8) + 'deg) rotateX(' + (-y*8) + 'deg) scale(1.03)';
            card.style.boxShadow  = (-x*12) + 'px ' + (y*12) + 'px 30px rgba(4,120,87,0.15)';
        });
        card.addEventListener('mouseleave', function () {
            card.style.transform = '';
            card.style.boxShadow = '';
        });
    });

    /* 6. Magnetic button */
    document.querySelectorAll('.btn-magnetic').forEach(function (btn) {
        btn.addEventListener('mousemove', function (e) {
            var r = btn.getBoundingClientRect();
            var x = (e.clientX - r.left - r.width  / 2) * 0.28;
            var y = (e.clientY - r.top  - r.height / 2) * 0.28;
            btn.style.transform = 'translate(' + x + 'px, ' + y + 'px)';
        });
        btn.addEventListener('mouseleave', function () {
            btn.style.transform = '';
        });
    });

});
</script>

@endsection