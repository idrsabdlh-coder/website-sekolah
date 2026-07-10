@extends('layouts.app')
@section('title', 'Visi & Misi')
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
    .delay-4 { animation-delay: 0.4s; }
    .delay-5 { animation-delay: 0.5s; }
</style>

<div class="relative bg-emerald-800 text-white py-16 overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-white/5 rounded-full"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
        <span class="inline-block bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4 fade-up delay-1">Profil Sekolah</span>
        <h1 class="text-4xl font-extrabold fade-up delay-2">Visi & Misi</h1>
        <p class="text-white mt-3 text-sm max-w-xl mx-auto fade-up delay-3">Arah dan tujuan {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }}</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12 space-y-6">

    {{-- VISI --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden fade-up delay-3 hover:shadow-md transition-shadow duration-300">
        <div class="bg-emerald-700 px-6 py-4">
            <h2 class="text-white font-bold text-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Visi
            </h2>
        </div>
        <div class="p-6">
            <div class="flex gap-4">
                <div class="w-1 bg-emerald-400 rounded-full shrink-0"></div>
                <p class="text-gray-700 leading-relaxed italic text-base">
                    "{{ get_setting('visi', 'Membentuk generasi yang religius, unggul dalam prestasi, mandiri, dan berwawasan global berdasarkan nilai-nilai Al-Quran dan As-Sunnah.') }}"
                </p>
            </div>
        </div>
    </div>

    {{-- MISI --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden fade-up delay-4 hover:shadow-md transition-shadow duration-300">
        <div class="bg-emerald-700 px-6 py-4">
            <h2 class="text-white font-bold text-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Misi
            </h2>
        </div>
        <div class="p-6">
            @if(get_setting('misi'))
                <div class="text-gray-700 leading-relaxed prose prose-sm max-w-none">{!! get_setting('misi') !!}</div>
            @else
                <ul class="space-y-3">
                    @foreach([
                        'Menyelenggarakan pendidikan umum yang diintegrasikan dengan pemahaman nilai Islam.',
                        'Mengembangkan potensi akademik dan non-akademik siswa secara optimal.',
                        'Membiasakan budaya disiplin, mandiri, dan berwawasan lingkungan global.',
                    ] as $i => $item)
                    <li class="flex items-start gap-3 group">
                        <span class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5 group-hover:bg-emerald-700 group-hover:text-white transition-colors duration-200">{{ $i + 1 }}</span>
                        <span class="text-gray-700 text-sm leading-relaxed">{{ $item }}</span>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- TUJUAN --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden fade-up delay-5 hover:shadow-md transition-shadow duration-300">
        <div class="bg-emerald-700 px-6 py-4">
            <h2 class="text-white font-bold text-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Tujuan
            </h2>
        </div>
        <div class="p-6">
            <ul class="space-y-3">
                @foreach([
                    'Meningkatkan keimanan dan ketaqwaan siswa kepada Allah SWT.',
                    'Menghasilkan lulusan yang kompeten dan berdaya saing tinggi.',
                    'Menciptakan lingkungan belajar yang kondusif, inovatif, dan berkarakter.',
                    'Mempersiapkan siswa untuk melanjutkan pendidikan ke jenjang yang lebih tinggi.',
                ] as $i => $item)
                <li class="flex items-start gap-3 group">
                    <span class="w-6 h-6 bg-amber-100 text-amber-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-200">{{ $i + 1 }}</span>
                    <span class="text-gray-700 text-sm leading-relaxed">{{ $item }}</span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Kembali --}}
    <div class="fade-up delay-5">
        <a href="{{ route('profil') }}" class="inline-flex items-center gap-2 text-emerald-700 font-semibold text-sm hover:text-emerald-800 hover:gap-3 transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Identitas Sekolah
        </a>
    </div>

</div>

@endsection