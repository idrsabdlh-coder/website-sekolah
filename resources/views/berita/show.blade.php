@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <!-- Tombol Kembali -->
    <div class="mb-6">
        <a href="{{ route('berita.index') }}" class="text-emerald-700 hover:text-emerald-600 font-semibold text-sm flex items-center gap-2 group">
            <i class="fa-solid fa-arrow-left transition group-hover:-translate-x-1"></i> Kembali ke Daftar Berita
        </a>
    </div>

    <!-- Artikel Utama -->
    <article class="bg-white border rounded-2xl shadow-sm overflow-hidden p-6 md:p-10">
        <!-- Judul & Info Rilis -->
        <header class="mb-8">
            <h1 class="text-2xl md:text-4xl font-extrabold text-gray-900 leading-tight">{{ $post->title }}</h1>
            <div class="flex items-center gap-4 text-gray-500 text-sm mt-4 border-y py-3">
                <span class="flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar-days text-emerald-600"></i>
                    {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                </span>
                <span class="flex items-center gap-1.5">
                    <i class="fa-regular fa-clock text-emerald-600"></i> Jam {{ $post->created_at->format('H:i') }} WIB
                </span>
            </div>
        </header>

        <!-- Gambar Utama / Thumbnail -->
        @if($post->thumbnail)
            <div class="mb-8 rounded-xl overflow-hidden max-h-[450px] bg-gray-100 border">
                <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <!-- Isi Konten Berita -->
        <div class="text-gray-700 leading-relaxed space-y-4 prose max-w-none">
            {!! $post->body !!}
        </div>
    </article>
</div>
@endsection