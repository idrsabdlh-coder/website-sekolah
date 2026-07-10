@extends('layouts.app')
@section('title', 'Sejarah Sekolah')
@section('content')

<style>
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .fade-up { animation: fadeUp 0.5s ease forwards; opacity: 0; }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    .delay-4 { animation-delay: 0.4s; }
</style>

<div class="relative bg-emerald-800 text-white py-16 overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-white/5 rounded-full"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
        <span class="inline-block bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4 fade-up delay-1">Profil Sekolah</span>
        <h1 class="text-4xl font-extrabold fade-up delay-2">Sejarah Sekolah</h1>
        <p class="text-white mt-3 text-sm max-w-xl mx-auto fade-up delay-3">Perjalanan panjang {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }}</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-12 fade-up delay-4">

        {{-- Icon dekorasi --}}
        <div class="flex items-center gap-4 mb-8">
            <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-700 shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-800">Perjalanan Kami</h2>
                <p class="text-xs text-gray-500 mt-0.5">Sejak {{ get_setting('tahun_berdiri', '-') }} hingga kini</p>
            </div>
        </div>

        {{-- Garis timeline --}}
        <div class="space-y-6 border-l-2 border-emerald-100 pl-6 ml-2">
            <div class="relative">
                <div class="absolute -left-[1.65rem] top-1 w-4 h-4 bg-emerald-600 rounded-full border-2 border-white shadow"></div>
                <p class="text-gray-700 leading-relaxed text-sm">
                    {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }} berdiri pada tahun {{ get_setting('tahun_berdiri', '-') }} di wilayah Kecamatan {{ get_setting('kecamatan', 'Jaten') }}, Kabupaten {{ get_setting('kabupaten', 'Karanganyar') }}, Provinsi {{ get_setting('provinsi', 'Jawa Tengah') }}.
                </p>
            </div>
            <div class="relative">
                <div class="absolute -left-[1.65rem] top-1 w-4 h-4 bg-emerald-500 rounded-full border-2 border-white shadow"></div>
                <p class="text-gray-700 leading-relaxed text-sm">
                    Sekolah ini didirikan atas dasar semangat para tokoh Muhammadiyah setempat yang ingin mewujudkan pendidikan berkualitas berbasis nilai-nilai Islam di lingkungan masyarakat sekitar.
                </p>
            </div>
            <div class="relative">
                <div class="absolute -left-[1.65rem] top-1 w-4 h-4 bg-amber-400 rounded-full border-2 border-white shadow"></div>
                <p class="text-gray-700 leading-relaxed text-sm">
                    Selama puluhan tahun berdiri, sekolah ini telah melahirkan ribuan alumni yang tersebar di berbagai bidang dan profesi, menjadi bukti nyata komitmen sekolah dalam mencetak generasi yang unggul, berakhlak mulia, dan bermanfaat bagi masyarakat.
                </p>
            </div>
        </div>

        {{-- Kembali --}}
        <div class="mt-10 pt-6 border-t border-gray-100">
            <a href="{{ route('profil') }}" class="inline-flex items-center gap-2 text-emerald-700 font-semibold text-sm hover:text-emerald-800 hover:gap-3 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Identitas Sekolah
            </a>
        </div>

    </div>
</div>

@endsection