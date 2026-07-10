<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', get_setting('meta_title', 'SMP Muhammadiyah 9 Jaten'))</title>
    <meta name="description" content="{{ get_setting('meta_description', '') }}">
    <meta name="keywords" content="{{ get_setting('meta_keywords', '') }}">
    
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: { 
                        muhammadiyah: { 
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            700: '#15803d',
                            800: '#005229', 
                            900: '#004221' 
                        } 
                    }
                },
            },
        }
    </script>
    <style>
        .glass-nav {
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        /* Dropdown profil */
        .profil-dropdown:hover .profil-menu,
        .profil-menu:hover {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .profil-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: all 0.2s ease;
        }
        /* Mobile submenu */
        .mobile-submenu {
            display: none;
        }
        .mobile-submenu.open {
            display: block;
        }

        /* ===== NAVBAR ANIMATIONS ===== */
        @keyframes navFadeDown {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .nav-item-anim {
            opacity: 0;
            animation: navFadeDown 0.35s ease forwards;
        }

        /* Underline hover/active */
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background-color: #15803d;
            border-radius: 9999px;
            transition: width 0.25s ease;
        }
        .nav-link:hover::after,
        .nav-link.active-link::after {
            width: calc(100% - 20px);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans flex flex-col min-h-screen antialiased selection:bg-emerald-700 selection:text-white">

<nav class="glass-nav border-b border-slate-100 sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            {{-- LOGO --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 p-1 bg-white rounded-xl shadow-sm border border-slate-100 transition-transform group-hover:scale-105 duration-300 flex items-center justify-center">
                    @if(get_setting('logo'))
                        <img src="{{ asset('storage/' . get_setting('logo')) }}" alt="Logo" class="w-full h-full object-contain">
                    @else
                        <img src="{{ asset('images/fotologo.png') }}" alt="Logo" class="w-full h-full object-contain">
                    @endif
                </div>
                <div>
                    <div class="font-extrabold text-muhammadiyah-800 text-sm md:text-base tracking-tight leading-tight transition-colors group-hover:text-muhammadiyah-700">
                        {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }}
                    </div>
                    <div class="text-xs font-medium text-slate-400 mt-0.5 flex items-center gap-1">
                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ get_setting('kecamatan', 'Jaten') }}, {{ get_setting('kabupaten', 'Karanganyar') }}
                    </div>
                </div>
            </a>
            
            {{-- DESKTOP MENU --}}
            <div class="hidden md:flex items-center gap-1 lg:gap-2">

                <a href="{{ route('home') }}"
                   class="nav-link nav-item-anim text-sm font-semibold px-3 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'text-muhammadiyah-700 bg-emerald-50 active-link' : 'text-slate-600 hover:text-muhammadiyah-700 hover:bg-slate-50' }}"
                   style="animation-delay: 0.05s">Beranda</a>

                {{-- DROPDOWN PROFIL --}}
                <div class="profil-dropdown relative nav-item-anim" style="animation-delay: 0.1s">
                    <button class="nav-link text-sm font-semibold px-3 py-2 rounded-lg transition flex items-center gap-1 {{ request()->routeIs('profil*') ? 'text-muhammadiyah-700 bg-emerald-50 active-link' : 'text-slate-600 hover:text-muhammadiyah-700 hover:bg-slate-50' }}">
                        Profil
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="profil-menu absolute top-full left-0 mt-1 w-56 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50">
                        <a href="{{ route('profil') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('profil') && !request()->is('profil/*') ? 'text-emerald-700 bg-emerald-50 font-semibold' : '' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                            Identitas Sekolah
                        </a>
                        <a href="{{ route('profil.sejarah') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('profil.sejarah') ? 'text-emerald-700 bg-emerald-50 font-semibold' : '' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Sejarah Sekolah
                        </a>
                        <a href="{{ route('profil.visimisi') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('profil.visimisi') ? 'text-emerald-700 bg-emerald-50 font-semibold' : '' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Visi &amp; Misi
                        </a>
                        <a href="{{ route('profil.fasilitas') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('profil.fasilitas') ? 'text-emerald-700 bg-emerald-50 font-semibold' : '' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            Fasilitas &amp; Keunggulan
                        </a>
                    </div>
                </div>

                <a href="{{ route('berita.index') }}"
                   class="nav-link nav-item-anim text-sm font-semibold px-3 py-2 rounded-lg transition {{ request()->routeIs('berita.*') ? 'text-muhammadiyah-700 bg-emerald-50 active-link' : 'text-slate-600 hover:text-muhammadiyah-700 hover:bg-slate-50' }}"
                   style="animation-delay: 0.15s">Berita</a>

                <a href="{{ route('galeri') }}"
                   class="nav-link nav-item-anim text-sm font-semibold px-3 py-2 rounded-lg transition {{ request()->routeIs('galeri') ? 'text-muhammadiyah-700 bg-emerald-50 active-link' : 'text-slate-600 hover:text-muhammadiyah-700 hover:bg-slate-50' }}"
                   style="animation-delay: 0.2s">Galeri</a>

                <a href="{{ route('prestasi') }}"
                   class="nav-link nav-item-anim text-sm font-semibold px-3 py-2 rounded-lg transition {{ request()->routeIs('prestasi') ? 'text-muhammadiyah-700 bg-emerald-50 active-link' : 'text-slate-600 hover:text-muhammadiyah-700 hover:bg-slate-50' }}"
                   style="animation-delay: 0.25s">Prestasi</a>

                <span class="h-5 w-px bg-slate-200 mx-2 nav-item-anim" style="animation-delay: 0.3s"></span>

                <a href="{{ route('ppdb.index') }}"
                   class="nav-item-anim bg-gradient-to-r from-emerald-700 to-muhammadiyah-800 text-white text-sm px-5 py-2.5 rounded-xl hover:shadow-lg hover:shadow-emerald-900/10 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 font-bold tracking-wide flex items-center gap-2"
                   style="animation-delay: 0.35s">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Daftar PPDB
                </a>
            </div>
            
            {{-- HAMBURGER --}}
            <button onclick="toggleMobileMenu()" class="md:hidden p-2.5 rounded-xl text-slate-600 hover:bg-slate-100 transition focus:outline-none" aria-label="Toggle Menu">
                <svg id="menu-icon" class="w-6 h-6 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>
    
    {{-- MOBILE MENU --}}
    <div id="mobile-menu" class="hidden md:hidden bg-white/95 border-b border-slate-100 absolute w-full left-0 px-4 py-4 space-y-1 shadow-xl backdrop-blur-lg transition-all duration-300 transform scale-95 opacity-0 origin-top">
        <a href="{{ route('home') }}" class="flex items-center gap-3 text-sm font-bold text-slate-700 py-3 px-4 rounded-xl hover:bg-slate-50 transition">Beranda</a>

        {{-- PROFIL MOBILE TOGGLE --}}
        <div>
            <button onclick="toggleMobileProfil()" class="w-full flex items-center justify-between text-sm font-bold text-slate-700 py-3 px-4 rounded-xl hover:bg-slate-50 transition">
                <span>Profil</span>
                <svg id="profil-arrow" class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div id="mobile-profil-submenu" class="mobile-submenu pl-4 space-y-1 mt-1">
                <a href="{{ route('profil') }}" class="flex items-center gap-2 text-sm text-slate-600 py-2.5 px-4 rounded-xl hover:bg-emerald-50 hover:text-emerald-700 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                    Identitas Sekolah
                </a>
                <a href="{{ route('profil.sejarah') }}" class="flex items-center gap-2 text-sm text-slate-600 py-2.5 px-4 rounded-xl hover:bg-emerald-50 hover:text-emerald-700 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Sejarah Sekolah
                </a>
                <a href="{{ route('profil.visimisi') }}" class="flex items-center gap-2 text-sm text-slate-600 py-2.5 px-4 rounded-xl hover:bg-emerald-50 hover:text-emerald-700 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Visi &amp; Misi
                </a>
                <a href="{{ route('profil.fasilitas') }}" class="flex items-center gap-2 text-sm text-slate-600 py-2.5 px-4 rounded-xl hover:bg-emerald-50 hover:text-emerald-700 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    Fasilitas &amp; Keunggulan
                </a>
            </div>
        </div>

        <a href="{{ route('berita.index') }}" class="flex items-center gap-3 text-sm font-bold text-slate-700 py-3 px-4 rounded-xl hover:bg-slate-50 transition">Berita</a>
        <a href="{{ route('galeri') }}" class="flex items-center gap-3 text-sm font-bold text-slate-700 py-3 px-4 rounded-xl hover:bg-slate-50 transition">Galeri</a>
        <a href="{{ route('prestasi') }}" class="flex items-center gap-3 text-sm font-bold text-slate-700 py-3 px-4 rounded-xl hover:bg-slate-50 transition">Prestasi</a>
        <div class="pt-2 px-2">
            <a href="{{ route('ppdb.index') }}" class="w-full bg-emerald-700 text-white text-center text-sm font-bold py-3 px-4 rounded-xl shadow-md block transition active:scale-95">Daftar PPDB Online</a>
        </div>
    </div>
</nav>

<main class="flex-grow">
    @yield('content')
</main>

<footer class="bg-gradient-to-b from-muhammadiyah-800 to-muhammadiyah-900 text-slate-200 mt-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-5 pointer-events-none">
        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
            <defs><pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M 20 0 L 0 0 0 20" fill="none" stroke="white" stroke-width="1"/></pattern></defs>
            <rect width="100%" height="100%" fill="url(#grid)" />
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative z-10 grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12">
        
        <div class="md:col-span-5 space-y-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 p-1 bg-white/10 rounded-xl backdrop-blur-sm flex items-center justify-center">
                    <img src="{{ asset('images/fotologo.png') }}" alt="Logo" class="w-full h-full object-contain brightness-110">
                </div>
                <h3 class="font-black text-xl text-white tracking-tight leading-tight">
                    {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }}
                </h3>
            </div>
            <p class="text-slate-300 text-sm leading-relaxed max-w-md">
                Sekolah Menengah Pertama unggulan yang berdedikasi melahirkan generasi cerdas, berakhlak mulia, unggul dalam prestasi, dan berakar kuat pada nilai-nilai keislaman.
            </p>
            <div class="flex items-center gap-3 pt-2">
                @if(get_setting('facebook'))
                    <a href="{{ get_setting('facebook') }}" target="_blank" class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white hover:bg-emerald-700 hover:border-transparent transition-all duration-300 shadow-sm" title="Facebook">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                    </a>
                @endif
                @if(get_setting('instagram'))
                    <a href="https://instagram.com/{{ get_setting('instagram') }}" target="_blank" class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white hover:bg-emerald-700 hover:border-transparent transition-all duration-300 shadow-sm" title="Instagram">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                @endif
                @if(get_setting('youtube'))
                    <a href="{{ get_setting('youtube') }}" target="_blank" class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white hover:bg-emerald-700 hover:border-transparent transition-all duration-300 shadow-sm" title="YouTube">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58z"/><polygon fill="white" points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"/></svg>
                    </a>
                @endif
            </div>
        </div>
        
        <div class="md:col-span-3 md:pl-6">
            <h4 class="font-bold text-white text-sm uppercase tracking-wider mb-5 border-l-2 border-amber-500 pl-3">Navigasi Situs</h4>
            <ul class="space-y-3 text-sm">
                <li><a href="{{ route('profil') }}" class="text-slate-300 hover:text-white transition flex items-center gap-2 group"><span class="w-1 h-1 bg-emerald-500 rounded-full group-hover:w-2 transition-all"></span>Identitas Sekolah</a></li>
                <li><a href="{{ route('profil.sejarah') }}" class="text-slate-300 hover:text-white transition flex items-center gap-2 group"><span class="w-1 h-1 bg-emerald-500 rounded-full group-hover:w-2 transition-all"></span>Sejarah Sekolah</a></li>
                <li><a href="{{ route('profil.visimisi') }}" class="text-slate-300 hover:text-white transition flex items-center gap-2 group"><span class="w-1 h-1 bg-emerald-500 rounded-full group-hover:w-2 transition-all"></span>Visi &amp; Misi</a></li>
                <li><a href="{{ route('profil.fasilitas') }}" class="text-slate-300 hover:text-white transition flex items-center gap-2 group"><span class="w-1 h-1 bg-emerald-500 rounded-full group-hover:w-2 transition-all"></span>Fasilitas &amp; Keunggulan</a></li>
                <li><a href="{{ route('berita.index') }}" class="text-slate-300 hover:text-white transition flex items-center gap-2 group"><span class="w-1 h-1 bg-emerald-500 rounded-full group-hover:w-2 transition-all"></span>Berita &amp; Pengumuman</a></li>
                <li><a href="{{ route('galeri') }}" class="text-slate-300 hover:text-white transition flex items-center gap-2 group"><span class="w-1 h-1 bg-emerald-500 rounded-full group-hover:w-2 transition-all"></span>Galeri Foto</a></li>
                <li><a href="{{ route('prestasi') }}" class="text-slate-300 hover:text-white transition flex items-center gap-2 group"><span class="w-1 h-1 bg-emerald-500 rounded-full group-hover:w-2 transition-all"></span>Prestasi Siswa</a></li>
                <li><a href="{{ route('ppdb.index') }}" class="text-amber-400 hover:text-amber-300 font-medium transition flex items-center gap-2 group"><span class="w-1 h-1 bg-amber-400 rounded-full group-hover:w-2 transition-all"></span>PPDB Online</a></li>
            </ul>
        </div>
        
        <div class="md:col-span-4">
            <h4 class="font-bold text-white text-sm uppercase tracking-wider mb-5 border-l-2 border-amber-500 pl-3">Hubungi Kami</h4>
            <ul class="space-y-3.5 text-sm">
                <li class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-emerald-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="text-slate-300 leading-relaxed">{{ get_setting('alamat', 'Jl. Mahabarata Banaran RT 04 RW 06 Ngringo') }}, {{ get_setting('kecamatan', 'Jaten') }}, {{ get_setting('kabupaten', 'Karanganyar') }}</span>
                </li>
                @if(get_setting('telepon'))
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="tel:{{ get_setting('telepon') }}" class="text-slate-300 hover:text-white transition">{{ get_setting('telepon') }}</a>
                    </li>
                @endif
                @if(get_setting('whatsapp'))
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397 0 12.008 0c3.201.001 6.212 1.244 8.477 3.513 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 12.004-11.952 12.004-.145 0-.294-.003-.443-.01-1.995.541-4.011 1.09-6.025 1.637l-.146.04-.323-.04A23.955 23.955 0 0 1 .057 24zm6.59-4.846c1.775 1.053 3.648 1.607 5.56 1.608 5.456 0 9.894-4.44 9.897-9.896.001-2.644-1.026-5.131-2.893-7c-1.868-1.869-4.355-2.9-7.002-2.901-5.462 0-9.898 4.438-9.902 9.892a9.834 9.834 0 0 0 1.514 5.163l.115.183-1.002 3.665 3.75-.983.18.107z"/></svg>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', get_setting('whatsapp')) }}" target="_blank" class="text-slate-300 hover:text-white transition font-medium text-emerald-300">WhatsApp Panduan</a>
                    </li>
                @endif
                @if(get_setting('email'))
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ get_setting('email') }}" class="text-slate-300 hover:text-white transition truncate">{{ get_setting('email') }}</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
    
    <div class="border-t border-white/10 text-center py-6 text-xs text-slate-400 font-medium">
        © {{ date('Y') }} {{ get_setting('nama_sekolah', 'SMP Muhammadiyah 9 Jaten') }}. Seluruh Hak Cipta Dilindungi.
    </div>
</footer>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        const icon = document.getElementById('menu-icon');
        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
            setTimeout(() => {
                menu.classList.remove('scale-95', 'opacity-0');
                menu.classList.add('scale-100', 'opacity-100');
            }, 10);
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';
        } else {
            menu.classList.remove('scale-100', 'opacity-100');
            menu.classList.add('scale-95', 'opacity-0');
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>';
            setTimeout(() => { menu.classList.add('hidden'); }, 300);
        }
    }

    function toggleMobileProfil() {
        const submenu = document.getElementById('mobile-profil-submenu');
        const arrow = document.getElementById('profil-arrow');
        submenu.classList.toggle('open');
        arrow.style.transform = submenu.classList.contains('open') ? 'rotate(180deg)' : 'rotate(0deg)';
    }
</script>

@stack('scripts')
</body>
</html>