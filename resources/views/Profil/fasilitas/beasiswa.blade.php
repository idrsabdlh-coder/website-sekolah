@extends('layouts.app')
@section('title', 'Beasiswa')
@section('content')

<div class="relative bg-emerald-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <span class="inline-block bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4">Fasilitas</span>
        <h1 class="text-4xl font-extrabold">Beasiswa</h1>
        <p class="text-white mt-3 text-sm">Program dukungan pendidikan bagi siswa berprestasi dan kurang mampu</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12 space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-700 mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Program Beasiswa</h2>
        <div class="text-gray-700 leading-relaxed space-y-3 text-sm">
            <p>{{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }} menyediakan program beasiswa sebagai bentuk komitmen kami dalam memastikan setiap siswa berpotensi dapat mengakses pendidikan berkualitas tanpa hambatan finansial.</p>
            <p>Program beasiswa kami mencakup beasiswa prestasi akademik, beasiswa non-akademik (olahraga, seni, hafidz), serta beasiswa bagi siswa dari keluarga kurang mampu.</p>
            <p>Untuk informasi lebih lanjut mengenai persyaratan dan pendaftaran beasiswa, silakan hubungi bagian administrasi sekolah.</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-8">
            @php $highlights = ['Beasiswa Prestasi Akademik', 'Beasiswa Non-Akademik', 'Bantuan Keluarga Kurang Mampu', 'Beasiswa Hafidz Quran', 'Beasiswa Olahraga', 'Beasiswa Seni & Budaya']; @endphp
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