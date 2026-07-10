<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMP Muhammadiyah 9 Jaten')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .nav-link { @apply text-gray-600 hover:text-blue-700 font-medium transition-colors duration-200; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

{{-- NAVBAR --}}
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-700 rounded-full flex items-center justify-center text-white font-bold text-sm">SM9</div>
                <div>
                    <div class="font-bold text-blue-800 text-sm leading-tight">SMP Muhammadiyah 9</div>
                    <div class="text-xs text-gray-500">Jaten, Karanganyar</div>
                </div>
            </a>
            <div class="hidden md:flex items-center gap-6">
                <a href="{{ route('home') }}" class="nav-link text-sm">Beranda</a>
                <a href="{{ route('profil') }}" class="nav-link text-sm">Profil</a>
                <a href="{{ route('berita.index') }}" class="nav-link text-sm">Berita</a>
                <a href="{{ route('galeri') }}" class="nav-link text-sm">Galeri</a>
                <a href="{{ route('prestasi') }}" class="nav-link text-sm">Prestasi</a>
                <a href="{{ route('kontak') }}" class="nav-link text-sm">Kontak</a>
                <a href="{{ route('ppdb.index') }}" class="bg-blue-700 text-white text-sm px-4 py-2 rounded-lg hover:bg-blue-800 transition font-medium">Daftar PPDB</a>
            </div>
            {{-- Mobile menu button --}}
            <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="md:hidden p-2 rounded text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>
    {{-- Mobile menu --}}
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t px-4 py-3 space-y-2">
        <a href="{{ route('home') }}" class="block text-sm text-gray-700 py-1">Beranda</a>
        <a href="{{ route('profil') }}" class="block text-sm text-gray-700 py-1">Profil</a>
        <a href="{{ route('berita.index') }}" class="block text-sm text-gray-700 py-1">Berita</a>
        <a href="{{ route('galeri') }}" class="block text-sm text-gray-700 py-1">Galeri</a>
        <a href="{{ route('prestasi') }}" class="block text-sm text-gray-700 py-1">Prestasi</a>
        <a href="{{ route('kontak') }}" class="block text-sm text-gray-700 py-1">Kontak</a>
        <a href="{{ route('ppdb.index') }}" class="block text-sm text-blue-700 font-medium py-1">Daftar PPDB</a>
    </div>
</nav>

{{-- CONTENT --}}
<main>
    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="bg-blue-900 text-white mt-16">
    <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
            <h3 class="font-bold text-lg mb-3">SMP Muhammadiyah 9 Jaten</h3>
            <p class="text-blue-200 text-sm leading-relaxed">Sekolah Menengah Pertama unggulan di Kecamatan Jaten, Kabupaten Karanganyar.</p>
        </div>
        <div>
            <h3 class="font-bold text-lg mb-3">Navigasi</h3>
            <ul class="space-y-1 text-sm text-blue-200">
                <li><a href="{{ route('profil') }}" class="hover:text-white">Profil Sekolah</a></li>
                <li><a href="{{ route('berita.index') }}" class="hover:text-white">Berita & Pengumuman</a></li>
                <li><a href="{{ route('galeri') }}" class="hover:text-white">Galeri</a></li>
                <li><a href="{{ route('prestasi') }}" class="hover:text-white">Prestasi</a></li>
                <li><a href="{{ route('ppdb.index') }}" class="hover:text-white">Pendaftaran PPDB</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-bold text-lg mb-3">Kontak</h3>
            <ul class="space-y-1 text-sm text-blue-200">
                <li>Jaten, Karanganyar, Jawa Tengah</li>
                <li>Telp: (0271) xxxxxx</li>
                <li>Email: info@smpmuh9jaten.sch.id</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-blue-800 text-center py-4 text-xs text-blue-300">
        © {{ date('Y') }} SMP Muhammadiyah 9 Jaten. All rights reserved.
    </div>
</footer>

</body>
</html>