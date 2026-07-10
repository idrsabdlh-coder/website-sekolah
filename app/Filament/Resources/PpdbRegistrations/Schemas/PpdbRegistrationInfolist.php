<?php

namespace App\Filament\Resources\PpdbRegistrations\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;

class PpdbRegistrationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                
                // Grid Utama: Membagi area Admin menjadi 3 Kolom di layar komputer (lg)
                Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])
                ->schema([
                    
                    // ==========================================
                    // PANEL KIRI & TENGAH (Lebar: 2 Kolom)
                    // ==========================================
                    Grid::make(1)
                        ->schema([
                            
                            // Section 1: Biodata Calon Siswa
                            Section::make('Data Calon Peserta Didik Baru')
                                ->icon('heroicon-o-user')
                                ->description('Informasi lengkap mengenai identitas calon siswa.')
                                ->columns(2)
                                ->schema([
                                    TextEntry::make('student_name')
                                        ->label('Nama Lengkap')
                                        ->columnSpanFull()
                                        ->weight('bold'),
                                        
                                    TextEntry::make('student_gender')
                                        ->label('Jenis Kelamin')
                                        ->formatStateUsing(fn ($state) => match(strtoupper((string) $state)) {
                                            'L', 'LAKI-LAKI' => 'Laki-laki',
                                            'P', 'PEREMPUAN' => 'Perempuan',
                                            default => $state ?? '-'
                                        }),
                                        
                                    TextEntry::make('religion')
                                        ->label('Agama')
                                        ->default('Islam'),

                                    TextEntry::make('student_birth_date')
                                        ->label('Tanggal Lahir')
                                        ->date('d F Y'),

                                    TextEntry::make('previous_school')
                                        ->label('Asal Sekolah (SD/MI)')
                                        ->icon('heroicon-m-academic-cap'),

                                    TextEntry::make('address')
                                        ->label('Alamat Lengkap Rumah')
                                        ->columnSpanFull()
                                        ->icon('heroicon-m-home'),
                                ]),

                            // Section 2: Data Orang Tua / Wali
                            Section::make('Data Orang Tua / Wali')
                                ->icon('heroicon-o-users')
                                ->description('Informasi kontak dan latar belakang wali siswa.')
                                ->columns(2)
                                ->schema([
                                    // Sisi Ayah
                                    TextEntry::make('father_name')
                                        ->label('Nama Lengkap Ayah')
                                        ->default('-')
                                        ->weight('semibold'),
                                    TextEntry::make('father_job')
                                        ->label('Pekerjaan Ayah')
                                        ->default('-'),
                                        
                                    // Sisi Ibu
                                    TextEntry::make('mother_name')
                                        ->label('Nama Lengkap Ibu')
                                        ->default('-')
                                        ->weight('semibold'),
                                    TextEntry::make('mother_job')
                                        ->label('Pekerjaan Ibu')
                                        ->default('-'),

                                    // Kontak Gabungan / Wali
                                    Grid::make(2)
                                        ->schema([
                                            TextEntry::make('parent_phone')
                                                ->label('No. HP / WhatsApp')
                                                ->icon('heroicon-m-phone')
                                                ->copyable()
                                                ->color('success'),
                                            TextEntry::make('parent_email')
                                                ->label('Email Aktif')
                                                ->icon('heroicon-m-envelope')
                                                ->default('-'),
                                        ])
                                        ->columnSpanFull(),
                                ]),

                            // Section 3: Nilai Ujian Akhir (Jika Ada di database)
                            Section::make('Daftar Nilai Ujian Akhir / Rapor')
                                ->icon('heroicon-o-document-text')
                                ->description('Nilai seleksi penunjang pendaftaran siswa.')
                                ->columns(4)
                                ->schema([
                                    TextEntry::make('score_indonesian')->label('Bhs. Indonesia')->default('0')->badge(),
                                    TextEntry::make('score_math')->label('Matematika')->default('0')->badge(),
                                    TextEntry::make('score_ipa')->label('IPA (Sains)')->default('0')->badge(),
                                    TextEntry::make('score_english')->label('Bhs. Inggris')->default('0')->badge(),
                                ])
                                ->compact(),
                        ])
                        ->columnSpan(['lg' => 2]),

                    // ==========================================
                    // PANEL KANAN / SIDEBAR (Lebar: 1 Kolom)
                    // ==========================================
                    Grid::make(1)
                        ->schema([
                            
                            // Section 4: Administrasi & Kelulusan
                            Section::make('Status Pendaftaran')
                                ->icon('heroicon-o-clipboard-document-check')
                                ->schema([
                                    TextEntry::make('registration_path')
                                        ->label('Jalur Masuk')
                                        ->badge()
                                        ->formatStateUsing(fn ($state) => ucfirst((string) $state))
                                        ->color(fn ($state) => match(strtolower((string) $state)) {
                                            'reguler'  => 'gray',
                                            'prestasi' => 'warning',
                                            'afirmasi' => 'success',
                                            default    => 'primary'
                                        }),

                                    TextEntry::make('status')
                                        ->label('Status Kelulusan PPDB')
                                        ->badge()
                                        ->formatStateUsing(fn ($state) => ucfirst((string) $state))
                                        ->color(fn ($state) => match(strtolower((string) $state)) {
                                            'pending'  => 'warning',
                                            'diterima' => 'success',
                                            'ditolak'  => 'danger',
                                            default    => 'gray'
                                        }),

                                    TextEntry::make('created_at')
                                        ->label('Tanggal & Waktu Daftar')
                                        ->dateTime('d F Y, H:i'),
                                ]),

                            // Section 5: Unduh Berkas Lampiran
                            Section::make('Berkas & Dokumen')
                                ->icon('heroicon-o-paper-clip')
                                ->schema([
                                    TextEntry::make('document_path')
                                     ->label('File Unggahan Calon Siswa')
                                    ->state(fn ($record) => $record->document_path)
                                    ->formatStateUsing(fn ($state) => $state
                                     ? '<a href="'.asset('storage/'.$state).'" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 hover:bg-emerald-100 rounded-lg text-xs font-semibold shadow-sm transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                     Buka Dokumen Pendukung
                                     </a>'
                                    : '<span class="text-gray-400 italic text-xs flex items-center gap-1">
                                     <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0019 16V8a1 1 0 00-1.6-.8l-5.334 4z"/></svg>
                                     Belum mengunggah lampiran
                                    </span>'
                                    )
                                        ->html(),
                                ]),
                        ])
                        ->columnSpan(['lg' => 1]),

                ]), // Akhir Grid Utama
            ]);
    }
}