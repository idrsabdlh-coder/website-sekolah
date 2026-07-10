@extends('layouts.app')
@section('title', 'Guru Berpengalaman')
@section('content')

<div class="relative bg-emerald-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <span class="inline-block bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4">Fasilitas</span>
        <h1 class="text-4xl font-extrabold">Guru Berpengalaman</h1>
        <p class="text-white mt-3 text-sm">Tenaga pendidik profesional dan berdedikasi</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12 space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-700 mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Tenaga Pengajar Kami</h2>
        <div class="text-gray-700 leading-relaxed space-y-3 text-sm">
            <p>{{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }} memiliki tenaga pendidik yang berpengalaman, bersertifikat, dan berkomitmen tinggi dalam mendidik generasi penerus bangsa.</p>
            <p>Seluruh guru kami telah menempuh pendidikan minimal S1 di bidangnya masing-masing dan banyak yang telah tersertifikasi sebagai pendidik profesional oleh pemerintah.</p>
            <p>Dengan pengalaman mengajar rata-rata lebih dari 5 tahun, para guru kami mampu memberikan pembelajaran yang efektif, inovatif, dan menyenangkan bagi siswa.</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-8">
            @php $highlights = ['Bersertifikat Pendidik', 'Pendidikan Min. S1', 'Berpengalaman 5+ Tahun', 'Inovatif & Kreatif', 'Pembimbing Ekstrakurikuler', 'Berintegritas Tinggi']; @endphp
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
