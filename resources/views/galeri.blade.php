@extends('layouts.app')

@section('title', 'Galeri Foto')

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
    .album-anim { opacity: 0; animation: fadeUp 0.5s ease forwards; }
    .photo-anim { opacity: 0; animation: fadeUp 0.4s ease forwards; }
</style>

{{-- HERO --}}
<div class="relative bg-emerald-800 text-white py-16 overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-white/5 rounded-full"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
        <span class="inline-block bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4 fade-up delay-1">Dokumentasi</span>
        <h1 class="text-4xl font-extrabold fade-up delay-2">Galeri Kegiatan</h1>
        <p class="text-white mt-3 text-sm max-w-xl mx-auto fade-up delay-3">Dokumentasi aktivitas dan momentum penting {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    @if(isset($albums) && $albums->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 items-start">
            @foreach($albums as $albumName => $images)
                <div class="space-y-4 album-anim" style="animation-delay: {{ $loop->index * 0.1 }}s">

                    {{-- Album Header --}}
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-700 text-white rounded-xl flex items-center justify-center shrink-0 hover:bg-emerald-600 hover:scale-110 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9l-2-2H5a2 2 0 01-2 2v8a2 2 0 012 2z"/>
                            </svg>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="text-base font-bold text-gray-800">{{ $albumName ?: 'Umum' }}</h2>
                            <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                {{ $images->count() }} Foto
                            </span>
                        </div>
                    </div>

                    {{-- Grid Foto --}}
                    <div class="grid grid-cols-1 gap-4">
                        @foreach($images as $image)
                            <div class="photo-anim bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300"
                                 style="animation-delay: {{ ($loop->parent->index * 0.1) + ($loop->index * 0.08) }}s">
                                <div class="overflow-hidden bg-gray-100 aspect-video relative">
                                    @if($image->file_path)
                                        <img src="{{ asset('storage/' . str_replace(['public/', 'storage/'], '', $image->file_path)) }}"
                                             alt="{{ $image->album }}"
                                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                        <div class="absolute inset-0 bg-emerald-900/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                                            <div class="bg-white/20 backdrop-blur-sm rounded-full p-3 scale-75 group-hover:scale-100 transition duration-300">
                                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                            </div>
                                        </div>
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-emerald-50">
                                            <svg class="w-10 h-10 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                @if($image->caption)
                                    <div class="px-4 py-3">
                                        <p class="text-gray-700 text-xs font-medium line-clamp-2">{{ $image->caption }}</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

    @else
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-16 text-center max-w-2xl mx-auto space-y-4 fade-up delay-1">
            <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Belum Ada Foto</h2>
            <p class="text-gray-500 max-w-md mx-auto text-sm leading-relaxed">
                Belum ada album foto kegiatan yang diunggah. Semua dokumentasi akan segera muncul di sini!
            </p>
        </div>
    @endif

</div>
@endsection