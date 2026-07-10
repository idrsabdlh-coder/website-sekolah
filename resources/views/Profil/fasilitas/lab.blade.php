@extends('layouts.app')
@section('title', 'Laboratorium')
@section('content')

<div class="relative bg-emerald-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <span class="inline-block bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4">Fasilitas</span>
        <h1 class="text-4xl font-extrabold">Laboratorium</h1>
        <p class="text-white mt-3 text-sm">Sarana praktik dan penelitian ilmiah siswa</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12 space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-700 mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v10.414l-3.707 3.707A1 1 0 006 19h12a1 1 0 00.707-1.879L15 13.414V3M9 3h6M9 3H7m8 0h2"/></svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Fasilitas Laboratorium</h2>
        <div class="text-gray-700 leading-relaxed space-y-3 text-sm">
            <p>{{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }} menyediakan laboratorium yang lengkap sebagai sarana praktik dan penelitian ilmiah bagi siswa.</p>
            <p>Laboratorium kami dilengkapi dengan peralatan modern yang mendukung pembelajaran sains, komputer, dan mata pelajaran lainnya secara praktis dan menyenangkan.</p>
            <p>Dengan fasilitas laboratorium yang memadai, siswa dapat mengembangkan kemampuan berpikir ilmiah dan keterampilan praktis sejak dini.</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-8">
            @php $highlights = ['Lab IPA', 'Lab Komputer', 'Peralatan Modern', 'Pembimbing Terlatih', 'Praktikum Rutin', 'Standar Keamanan']; @endphp
            @foreach($highlights as $h)
            <div class="flex items-center gap-2 bg-emerald-50 rounded-xl px-4 py-3 text-sm text-emerald-800 font-medium">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ $h }}
            </div>
            @endforeach
        </div>
    </div>
    <a href="{{ route('profil.fasilitas') }}" class="inline-flex items-center gap-2 text-emerald-700 font-semibold text-sm hover:text-emerald-800 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Fasilitas
    </a>
</div>

@endsection
