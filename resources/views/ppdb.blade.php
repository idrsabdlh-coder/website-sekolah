@extends('layouts.app')

@section('title', 'Pendaftaran PPDB - SMP Muhammadiyah 9 Jaten')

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
    .card-anim { opacity: 0; animation: fadeUp 0.5s ease forwards; }
</style>

{{-- Hero --}}
<div class="relative bg-emerald-800 text-white py-12 shadow-sm overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-white/5 rounded-full"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
        <h1 class="text-3xl font-extrabold fade-up delay-1">Penerimaan Peserta Didik Baru</h1>
        <p class="text-emerald-200 mt-2 text-sm fade-up delay-2">Tahun Ajaran Baru · SMP Muhammadiyah 9 Jaten, Karanganyar</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="mb-8 bg-green-50 border border-green-200 text-green-800 rounded-xl px-5 py-4 flex items-start gap-3 fade-up delay-1">
            <svg class="w-5 h-5 mt-0.5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Info Jalur --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
        <div class="card-anim bg-white border border-emerald-100 rounded-xl p-5 text-center shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300" style="animation-delay:0.1s">
            <div class="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center mx-auto mb-3 hover:scale-110 transition-transform duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7 7h10M7 12h4m-4 5h10"/>
                </svg>
            </div>
            <h3 class="font-bold text-gray-800 text-sm">Jalur Reguler</h3>
            <p class="text-xs text-gray-500 mt-1">Pendaftaran umum untuk semua calon siswa baru</p>
        </div>
        <div class="card-anim bg-white border border-yellow-100 rounded-xl p-5 text-center shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300" style="animation-delay:0.2s">
            <div class="w-10 h-10 bg-yellow-100 text-yellow-700 rounded-full flex items-center justify-center mx-auto mb-3 hover:scale-110 transition-transform duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
            <h3 class="font-bold text-gray-800 text-sm">Jalur Prestasi</h3>
            <p class="text-xs text-gray-500 mt-1">Untuk siswa berprestasi akademik maupun non-akademik</p>
        </div>
        <div class="card-anim bg-white border border-green-100 rounded-xl p-5 text-center shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300" style="animation-delay:0.3s">
            <div class="w-10 h-10 bg-green-100 text-green-700 rounded-full flex items-center justify-center mx-auto mb-3 hover:scale-110 transition-transform duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <h3 class="font-bold text-gray-800 text-sm">Jalur Afirmasi</h3>
            <p class="text-xs text-gray-500 mt-1">Untuk siswa dari keluarga kurang mampu secara ekonomi</p>
        </div>
    </div>

    {{-- Preview Formulir PDF --}}
    <div class="mb-8 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden fade-up delay-4">
        <div class="bg-emerald-700 px-6 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <p class="text-emerald-300 text-xs font-semibold uppercase tracking-widest mb-0.5">Langkah 1</p>
                <h2 class="text-white font-bold text-base flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Formulir Pendaftaran Resmi PPDB 2025/2026
                </h2>
                <p class="text-emerald-300 text-xs mt-0.5">Cetak formulir ini, isi dengan lengkap, lalu upload di Langkah 2</p>
            </div>
            <a href="https://drive.google.com/uc?export=download&id=1_ROhM_YagbK3i4b5KlqwZAlkgpRkfgrP"
               target="_blank"
               class="shrink-0 bg-amber-400 hover:bg-amber-300 hover:scale-105 active:scale-95 text-emerald-950 font-bold py-2.5 px-5 rounded-xl transition-all duration-200 shadow flex items-center gap-2 text-sm whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Unduh PDF
            </a>
        </div>
        <iframe
            src="https://drive.google.com/file/d/1_ROhM_YagbK3i4b5KlqwZAlkgpRkfgrP/preview"
            width="100%" height="580"
            allow="autoplay"
            class="w-full block border-0">
        </iframe>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 fade-up delay-5">
        <p class="text-emerald-600 text-xs font-semibold uppercase tracking-widest mb-1">Langkah 2</p>
        <h2 class="text-xl font-bold text-gray-800 mb-1">Formulir Pendaftaran Online</h2>
        <p class="text-sm text-gray-500 mb-8">Isi semua data dengan benar dan lengkap. Tanda <span class="text-red-500">*</span> wajib diisi.</p>

        <form action="{{ route('ppdb.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            {{-- Data Siswa --}}
            <div>
                <h3 class="text-sm font-semibold text-emerald-700 uppercase tracking-wide mb-4 pb-2 border-b border-emerald-50">Data Calon Siswa</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap Siswa <span class="text-red-500">*</span></label>
                        <input type="text" name="student_name" value="{{ old('student_name') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition @error('student_name') border-red-400 @enderror"
                            placeholder="Nama lengkap sesuai akta kelahiran">
                        @error('student_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" name="student_birth_date" value="{{ old('student_birth_date') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition @error('student_birth_date') border-red-400 @enderror">
                        @error('student_birth_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select name="student_gender"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition @error('student_gender') border-red-400 @enderror">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('student_gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('student_gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('student_gender')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Asal Sekolah (SD/MI)</label>
                        <input type="text" name="previous_school" value="{{ old('previous_school') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition"
                            placeholder="Nama SD/MI asal">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                        <textarea name="address" rows="3"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition @error('address') border-red-400 @enderror"
                            placeholder="Alamat tempat tinggal siswa saat ini">{{ old('address') }}</textarea>
                        @error('address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Data Orang Tua --}}
            <div>
                <h3 class="text-sm font-semibold text-emerald-700 uppercase tracking-wide mb-4 pb-2 border-b border-emerald-50">Data Orang Tua / Wali</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Orang Tua / Wali <span class="text-red-500">*</span></label>
                        <input type="text" name="parent_name" value="{{ old('parent_name') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition @error('parent_name') border-red-400 @enderror"
                            placeholder="Nama lengkap orang tua / wali">
                        @error('parent_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. HP / WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" name="parent_phone" value="{{ old('parent_phone') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition @error('parent_phone') border-red-400 @enderror"
                            placeholder="08xxxxxxxxxx">
                        @error('parent_phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Orang Tua</label>
                        <input type="email" name="parent_email" value="{{ old('parent_email') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition"
                            placeholder="email@contoh.com (opsional)">
                    </div>
                </div>
            </div>

            {{-- Jalur Pendaftaran --}}
            <div>
                <h3 class="text-sm font-semibold text-emerald-700 uppercase tracking-wide mb-4 pb-2 border-b border-emerald-50">Jalur Pendaftaran</h3>
                <div class="max-w-xs">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jalur Pendaftaran <span class="text-red-500">*</span></label>
                    <select name="registration_path"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition @error('registration_path') border-red-400 @enderror">
                        <option value="">-- Pilih Jalur --</option>
                        <option value="reguler"  {{ old('registration_path') == 'reguler'  ? 'selected' : '' }}>Reguler</option>
                        <option value="prestasi" {{ old('registration_path') == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                        <option value="afirmasi" {{ old('registration_path') == 'afirmasi' ? 'selected' : '' }}>Afirmasi</option>
                    </select>
                    @error('registration_path')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Upload Dokumen --}}
            <div>
                <h3 class="text-sm font-semibold text-emerald-700 uppercase tracking-wide mb-4 pb-2 border-b border-emerald-50">Upload Dokumen</h3>
                <p class="text-xs text-gray-500 mb-5">Format yang diterima: PDF, JPG, PNG. Ukuran maks. per file: 2MB.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Formulir Pendaftaran yang Sudah Diisi <span class="text-red-500">*</span>
                        </label>
                        <label for="formulir_file"
                            class="flex items-center gap-3 border-2 border-dashed border-emerald-300 hover:border-emerald-500 hover:bg-emerald-50 rounded-lg px-4 py-3 cursor-pointer transition-all duration-200 @error('formulir_file') border-red-400 @enderror">
                            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <span id="label-formulir" class="text-sm text-gray-500 truncate">Pilih file formulir yang sudah diisi dan ditandatangani</span>
                            <input type="file" id="formulir_file" name="formulir_file" accept=".pdf,.jpg,.jpeg,.png" class="hidden"
                                onchange="setLabel(this,'label-formulir')">
                        </label>
                        @error('formulir_file')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    @foreach([
                        ['id' => 'ijazah_file', 'label' => 'Foto Copy Ijazah / SKHUN', 'name' => 'ijazah_file', 'labelId' => 'label-ijazah'],
                        ['id' => 'kk_file',     'label' => 'Foto Copy Kartu Keluarga (KK)', 'name' => 'kk_file', 'labelId' => 'label-kk'],
                        ['id' => 'akte_file',   'label' => 'Foto Copy Akte Kelahiran', 'name' => 'akte_file', 'labelId' => 'label-akte'],
                        ['id' => 'foto_file',   'label' => 'Pas Foto 3×4', 'name' => 'foto_file', 'labelId' => 'label-foto'],
                    ] as $doc)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $doc['label'] }}</label>
                        <label for="{{ $doc['id'] }}"
                            class="flex items-center gap-3 border-2 border-dashed border-gray-200 hover:border-emerald-400 hover:bg-emerald-50 rounded-lg px-4 py-3 cursor-pointer transition-all duration-200">
                            <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span id="{{ $doc['labelId'] }}" class="text-sm text-gray-400 truncate">Pilih file (opsional)</span>
                            <input type="file" id="{{ $doc['id'] }}" name="{{ $doc['name'] }}" accept=".pdf,.jpg,.jpeg,.png" class="hidden"
                                onchange="setLabel(this,'{{ $doc['labelId'] }}')">
                        </label>
                        @error($doc['name'])<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    @endforeach

                </div>
            </div>

            {{-- Submit --}}
            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-emerald-700 hover:bg-emerald-800 active:scale-95 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 text-sm shadow-sm hover:shadow-md">
                    Kirim Pendaftaran
                </button>
                <p class="text-xs text-gray-400 text-center mt-3">Dengan mengirim formulir ini, Anda menyetujui data yang diberikan adalah benar dan dapat dipertanggungjawabkan.</p>
            </div>

        </form>
    </div>

</div>

<script>
function setLabel(input, labelId) {
    if (input.files && input.files[0]) {
        const f = input.files[0];
        const el = document.getElementById(labelId);
        el.textContent = '✓ ' + f.name + ' (' + (f.size / 1024 / 1024).toFixed(2) + ' MB)';
        el.classList.remove('text-gray-400', 'text-gray-500');
        el.classList.add('text-emerald-700', 'font-medium');
    }
}
</script>

@endsection