@extends('layouts.app')

@section('title', 'Identitas Sekolah')

@section('content')

<style>
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .fade-up { animation: fadeUp 0.5s ease forwards; opacity: 0; }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    .delay-4 { animation-delay: 0.4s; }
    .delay-5 { animation-delay: 0.5s; }
</style>

{{-- HERO --}}
<div class="relative bg-emerald-800 text-white py-16 overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-white/5 rounded-full"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
        <span class="inline-block bg-amber-500 text-emerald-950 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4 fade-up delay-1">Profil Sekolah</span>
        <h1 class="text-4xl font-extrabold fade-up delay-2">Identitas Sekolah</h1>
        <p class="text-white mt-3 text-sm max-w-xl mx-auto fade-up delay-3">Mengenal lebih dekat {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }}</p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 py-12 space-y-8">

    {{-- IDENTITAS --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden fade-up delay-1">
        <div class="bg-emerald-700 px-6 py-4">
            <h2 class="text-white font-bold text-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Identitas Sekolah
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 text-sm">
                @php
                $identitas = [
                    ['label' => 'Nama Sekolah',   'value' => get_setting('nama_sekolah', '-')],
                    ['label' => 'NPSN',            'value' => get_setting('npsn', '-')],
                    ['label' => 'Akreditasi',      'value' => get_setting('akreditasi', '-')],
                    ['label' => 'Tahun Berdiri',   'value' => get_setting('tahun_berdiri', '-')],
                    ['label' => 'Kepala Sekolah',  'value' => get_setting('kepala_sekolah', '-')],
                    ['label' => 'Kecamatan',       'value' => get_setting('kecamatan', '-')],
                    ['label' => 'Kabupaten',       'value' => get_setting('kabupaten', '-')],
                    ['label' => 'Provinsi',        'value' => get_setting('provinsi', '-')],
                    ['label' => 'Telepon',         'value' => get_setting('telepon', '-')],
                    ['label' => 'Email',           'value' => get_setting('email', '-')],
                    ['label' => 'Kode Pos',        'value' => get_setting('kode_pos', '-')],
                    ['label' => 'Alamat',          'value' => get_setting('alamat', '-')],
                ];
                @endphp
                @foreach($identitas as $item)
                <div class="flex py-3 px-3 border-b border-gray-50 hover:bg-emerald-50/50 transition-colors duration-200">
                    <span class="text-gray-500 w-40 shrink-0">{{ $item['label'] }}</span>
                    <span class="text-gray-800 font-semibold">: {{ $item['value'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- LINK KE HALAMAN PROFIL LAINNYA --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('profil.sejarah') }}" class="group bg-white border border-gray-100 hover:border-emerald-300 hover:shadow-md rounded-2xl p-6 flex items-center gap-4 transition-all duration-300 fade-up delay-2">
            <div class="w-12 h-12 bg-emerald-100 group-hover:bg-emerald-200 rounded-xl flex items-center justify-center text-emerald-700 shrink-0 transition-all duration-300 group-hover:scale-110">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="font-bold text-gray-800 text-sm group-hover:text-emerald-700 transition-colors">Sejarah Sekolah</div>
                <div class="text-xs text-gray-500 mt-0.5">Perjalanan panjang kami</div>
            </div>
        </a>
        <a href="{{ route('profil.visimisi') }}" class="group bg-white border border-gray-100 hover:border-emerald-300 hover:shadow-md rounded-2xl p-6 flex items-center gap-4 transition-all duration-300 fade-up delay-3">
            <div class="w-12 h-12 bg-emerald-100 group-hover:bg-emerald-200 rounded-xl flex items-center justify-center text-emerald-700 shrink-0 transition-all duration-300 group-hover:scale-110">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </div>
            <div>
                <div class="font-bold text-gray-800 text-sm group-hover:text-emerald-700 transition-colors">Visi &amp; Misi</div>
                <div class="text-xs text-gray-500 mt-0.5">Arah dan tujuan sekolah</div>
            </div>
        </a>
        <a href="{{ route('profil.fasilitas') }}" class="group bg-white border border-gray-100 hover:border-emerald-300 hover:shadow-md rounded-2xl p-6 flex items-center gap-4 transition-all duration-300 fade-up delay-4">
            <div class="w-12 h-12 bg-emerald-100 group-hover:bg-emerald-200 rounded-xl flex items-center justify-center text-emerald-700 shrink-0 transition-all duration-300 group-hover:scale-110">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            </div>
            <div>
                <div class="font-bold text-gray-800 text-sm group-hover:text-emerald-700 transition-colors">Fasilitas &amp; Keunggulan</div>
                <div class="text-xs text-gray-500 mt-0.5">Sarana dan prasarana</div>
            </div>
        </a>
    </div>

    {{-- KONTAK & MAPS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 fade-up delay-5">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
            <h3 class="font-bold text-gray-800 text-base border-b pb-3">Informasi Kontak</h3>
            <div class="flex items-start gap-3 group">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-700 shrink-0 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <span class="font-semibold text-sm text-gray-800 block">Alamat</span>
                    <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ get_setting('alamat', 'Jaten') }}, Kec. {{ get_setting('kecamatan', 'Jaten') }}, {{ get_setting('kabupaten', 'Karanganyar') }}, {{ get_setting('provinsi', 'Jawa Tengah') }}</p>
                </div>
            </div>
            @if(get_setting('email'))
            <div class="flex items-start gap-3 group">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-700 shrink-0 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <span class="font-semibold text-sm text-gray-800 block">Email</span>
                    <p class="text-xs text-gray-500 mt-0.5">{{ get_setting('email') }}</p>
                </div>
            </div>
            @endif
            @if(get_setting('telepon') || get_setting('whatsapp'))
            <div class="flex items-start gap-3 group">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-700 shrink-0 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <div>
                    <span class="font-semibold text-sm text-gray-800 block">Telepon / WA</span>
                    <p class="text-xs text-gray-500 mt-0.5">{{ get_setting('telepon') ?: get_setting('whatsapp') }}</p>
                </div>
            </div>
            @endif
            <div class="pt-1">
                <span class="font-semibold text-sm text-gray-800 block mb-3">Sosial Media</span>
                <div class="flex gap-2">
                    @if(get_setting('instagram'))
                    <a href="https://instagram.com/{{ get_setting('instagram') }}" target="_blank" class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 text-white rounded-xl flex items-center justify-center shadow-sm hover:scale-110 hover:shadow-md transition-all duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5" stroke-width="2"/><path stroke-width="2" d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line stroke-width="2" x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    @endif
                    @if(get_setting('youtube'))
                    <a href="{{ get_setting('youtube') }}" target="_blank" class="w-10 h-10 bg-red-600 text-white rounded-xl flex items-center justify-center shadow-sm hover:scale-110 hover:shadow-md transition-all duration-300">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58z"/><polygon fill="white" points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"/></svg>
                    </a>
                    @endif
                    @if(get_setting('facebook'))
                    <a href="{{ get_setting('facebook') }}" target="_blank" class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center shadow-sm hover:scale-110 hover:shadow-md transition-all duration-300">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                    </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Maps --}}
        <div class="md:col-span-2 rounded-2xl overflow-hidden shadow-sm border border-gray-100 min-h-[350px]">
            @php
                $mapsEmbed = get_setting('maps_embed');
                $isEmbedUrl = $mapsEmbed && str_contains($mapsEmbed, 'maps/embed');
                $query = urlencode(get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') . ' ' . get_setting('kecamatan', 'Jaten') . ' ' . get_setting('kabupaten', 'Karanganyar'));
            @endphp
            @if($isEmbedUrl)
                <iframe src="{{ $mapsEmbed }}" class="w-full h-full min-h-[350px] border-0" allowfullscreen="" loading="lazy"></iframe>
            @else
                <iframe src="https://maps.google.com/maps?q={{ $query }}&t=&z=16&ie=UTF-8&iwloc=&output=embed" class="w-full h-full min-h-[350px] border-0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            @endif
        </div>
    </div>

</div>

@endsection