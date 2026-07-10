<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User; // Ditambahkan agar bisa memanggil model User
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Ditambahkan untuk enkripsi password

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BUAT USER ADMIN UNTUK LOGIN FILAMENT
        User::updateOrCreate(
            ['email' => 'idrsabdlh@gmail.com'], // Cek apakah email ini sudah ada
            [
                'name' => 'Admin Sekolah',
                'password' => Hash::make('admin123'), // Password Anda, silakan diganti jika perlu
            ]
        );

        // 2. DATA AWAL PENGATURAN HERO BANNER
        Setting::updateOrCreate(
            ['key' => 'hero_title'],
            [
                'label' => 'Judul Utama Banner',
                'value' => 'Revitalisasi Branding Menuju Generasi Rabbani',
                'type' => 'text',
                'group' => 'hero'
            ]
        );

        Setting::updateOrCreate(
            ['key' => 'hero_description'],
            [
                'label' => 'Deskripsi Banner',
                'value' => 'Membentuk insan yang bertakwa, berakhlak mulia, cerdas, kreatif, dan siap bersaing di era global bersama SMP Muhammadiyah 9 Jaten.',
                'type' => 'textarea',
                'group' => 'hero'
            ]
        );

        Setting::updateOrCreate(
            ['key' => 'hero_image'],
            [
                'label' => 'Foto Sekolah (Banner)',
                'value' => null, 
                'type' => 'file',
                'group' => 'hero'
            ]
        );
    }
}