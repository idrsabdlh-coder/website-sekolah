@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<div class="bg-emerald-800 text-white py-12 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-3xl font-extrabold">Hubungi Kontak Kami</h1>
        <p class="text-white opacity-90 mt-2 text-sm font-medium">Kami siap melayani pertanyaan Anda seputar informasi akademik dan PPDB</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm space-y-6">
        <h3 class="text-lg font-bold text-gray-900 border-b pb-2">Informasi Operasional</h3>
        
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-emerald-50 rounded-lg flex items-center justify-center text-emerald-700 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <span class="font-semibold block text-sm text-gray-800">Alamat Kampus</span>
                <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">Jaten, Kabupaten Karanganyar, Jawa Tengah, Indonesia</p>
            </div>
        </div>

        <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-emerald-50 rounded-lg flex items-center justify-center text-emerald-700 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
            </div>
            <div>
                <span class="font-semibold block text-sm text-gray-800">Telepon / Tata Usaha</span>
                <p class="text-xs text-gray-500 mt-0.5">(62) 856-6985-3336</p>
            </div>
        </div>

        <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-emerald-50 rounded-lg flex items-center justify-center text-emerald-700 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <span class="font-semibold block text-sm text-gray-800">Email Resmi</span>
                <p class="text-xs text-gray-500 mt-0.5">info@smpmuh9jaten.sch.id</p>
            </div>
        </div>
    </div>

    <div class="md:col-span-2 bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm h-80 md:h-auto min-h-[300px]">
        <iframe 
            src="https://maps.google.com/maps?q=SMP%20Muhammadiyah%209%20Jaten&t=&z=15&ie=UTF-8&iwloc=&output=embed" 
            class="w-full h-full border-0" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>
@endsection