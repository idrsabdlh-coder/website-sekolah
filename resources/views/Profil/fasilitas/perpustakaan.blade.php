@extends('layouts.app')
@section('title', 'Perpustakaan')
@section('content')

<div class="relative bg-emerald-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <span class="inline-block bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4">Fasilitas</span>
        <h1 class="text-4xl font-extrabold">Perpustakaan</h1>
        <p class="text-white mt-3 text-sm">Pusat literasi dan sumber belajar siswa</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12 space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-700 mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Tentang Perpustakaan</h2>
        <div class="text-gray-700 leading-relaxed space-y-3 text-sm">
            <p>Perpustakaan {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }} merupakan pusat sumber belajar yang menyediakan berbagai koleksi buku pelajaran, buku referensi, ensiklopedia, majalah, dan bahan bacaan ilmiah lainnya.</p>
            <p>Ruangan perpustakaan dirancang nyaman dengan tempat duduk yang memadai, pencahayaan yang baik, dan suasana kondusif untuk membaca dan belajar.</p>
            <p>Perpustakaan juga dilengkapi dengan akses internet agar siswa dapat memperluas wawasan melalui sumber digital.</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-8">
            @php $highlights = ['Ribuan Koleksi Buku', 'Ruang Baca Nyaman', 'Akses Internet', 'Buku Referensi', 'Majalah & Jurnal', 'Bebas Dipinjam Siswa']; @endphp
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