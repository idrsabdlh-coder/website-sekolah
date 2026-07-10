@extends('layouts.app')

@section('title', 'Berita & Kegiatan')

@section('content')

<style>
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .fade-up { animation: fadeUp 0.5s ease forwards; opacity: 0; }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    .card-anim { opacity: 0; animation: fadeUp 0.5s ease forwards; }
</style>

{{-- HERO --}}
<div class="relative bg-emerald-800 text-white py-16 overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-white/5 rounded-full"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
        <span class="inline-block bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4 fade-up delay-1">Informasi Terkini</span>
        <h1 class="text-4xl font-extrabold fade-up delay-2">Berita & Kegiatan</h1>
        <p class="text-white mt-3 text-sm max-w-xl mx-auto fade-up delay-3">Informasi terbaru seputar agenda dan prestasi {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    @forelse ($posts as $post)
        @if($loop->first)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @endif

        <a href="{{ $post->source_url ?: route('berita.show', $post->slug) }}"
           @if($post->source_url) target="_blank" rel="noopener" @endif
           class="card-anim bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col group"
           style="animation-delay: {{ $loop->index * 0.1 }}s">
            <div class="h-52 bg-gray-100 overflow-hidden relative">
                @if($post->thumbnail)
                    <img src="{{ asset('storage/' . str_replace(['public/', 'storage/'], '', $post->thumbnail)) }}"
                         alt="{{ $post->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-emerald-50">
                        <svg class="w-12 h-12 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                @endif
                {{-- Overlay --}}
                <div class="absolute inset-0 bg-emerald-900/0 group-hover:bg-emerald-900/10 transition-all duration-300"></div>
                <span class="absolute top-3 left-3 bg-emerald-700 text-white text-xs px-3 py-1 rounded-lg font-medium shadow">
                    {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                </span>
            </div>
            <div class="p-5 flex-grow flex flex-col justify-between space-y-3">
                <div>
                    <h3 class="font-bold text-gray-900 line-clamp-2 group-hover:text-emerald-700 transition-colors duration-200 text-base leading-snug">
                        {{ $post->title }}
                    </h3>
                    <p class="text-gray-500 text-sm line-clamp-3 leading-relaxed mt-2">
                        {!! strip_tags($post->body) !!}
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 text-emerald-600 font-semibold text-sm mt-2">
                    Baca Selengkapnya
                    <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </span>
            </div>
        </a>

        @if($loop->last)
        </div>
        @endif

    @empty
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-16 text-center max-w-2xl mx-auto space-y-4 fade-up delay-1">
            <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Belum Ada Berita</h2>
            <p class="text-gray-500 max-w-md mx-auto text-sm leading-relaxed">
                Semua kabar kegiatan sekolah terbaru akan segera muncul di sini.
            </p>
        </div>
    @endforelse

    @if($posts->hasPages())
    <div class="mt-10 flex justify-center fade-up delay-3">
        {{ $posts->links() }}
    </div>
    @endif

</div>
@endsection