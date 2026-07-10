@extends('layouts.app')

@section('title', 'Prestasi Sekolah')

@section('content')

<style>
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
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
        <span class="inline-block bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4 fade-up delay-1">Kebanggaan Kami</span>
        <h1 class="text-4xl font-extrabold fade-up delay-2">Prestasi Juara</h1>
        <p class="text-white mt-3 text-sm max-w-xl mx-auto fade-up delay-3">Daftar torehan prestasi kebanggaan siswa-siswi {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    @if($achievements->isEmpty())
        <div class="bg-white rounded-2xl p-8 md:p-16 text-center border border-gray-100 shadow-sm max-w-2xl mx-auto space-y-4 fade-up delay-1">
            <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Belum Ada Rekam Prestasi</h2>
            <p class="text-gray-500 text-sm max-w-md mx-auto leading-relaxed">Halaman ini akan segera diperbarui begitu entri prestasi diinput oleh admin.</p>
        </div>

    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($achievements as $achievement)
                <div class="card-anim bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 group"
                     style="animation-delay: {{ $loop->index * 0.1 }}s">

                    {{-- Foto --}}
                    <div class="h-52 bg-gray-100 flex items-center justify-center relative overflow-hidden">
                        @if($achievement->image)
                            <img src="{{ asset('storage/' . $achievement->image) }}"
                                 alt="{{ $achievement->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-emerald-900/0 group-hover:bg-emerald-900/10 transition-all duration-300"></div>
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-amber-50">
                                <svg class="w-16 h-16 text-amber-300 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 bg-emerald-700 text-white text-xs font-bold px-3 py-1 rounded-lg shadow">
                            Tahun {{ $achievement->year }}
                        </span>
                    </div>

                    {{-- Konten --}}
                    <div class="p-5 flex-grow flex flex-col justify-between space-y-4">
                        <div>
                            <span class="inline-block text-xs uppercase font-bold tracking-wider px-3 py-1 rounded-full transition-all duration-200 {{ $achievement->category === 'akademik' ? 'bg-blue-50 text-blue-700 border border-blue-200 group-hover:bg-blue-100' : 'bg-amber-50 text-amber-700 border border-amber-200 group-hover:bg-amber-100' }}">
                                {{ $achievement->category }}
                            </span>
                            <h3 class="font-bold text-gray-900 text-base mt-3 leading-snug group-hover:text-emerald-700 transition-colors duration-200">
                                {{ $achievement->title }}
                            </h3>
                        </div>

                        @if($achievement->level)
                            <div class="bg-emerald-50 rounded-xl p-3 border border-emerald-100 text-xs text-gray-600 flex items-center gap-2 group-hover:bg-emerald-100 transition-colors duration-200">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                                <span>Tingkat: <strong class="text-gray-800">{{ $achievement->level }}</strong></span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection