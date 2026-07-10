<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Daftarkan fungsi helper global jika tabel settings sudah bermigrasi
        if (!function_exists('get_setting') && Schema::hasTable('settings')) {
            function get_setting($key, $default = null) {
                // Gunakan cache opsional jika ingin performa lebih cepat, atau query langsung:
                $setting = Setting::where('key', $key)->first();
                return ($setting && !is_null($setting->value)) ? $setting->value : $default;
            }
        }
    }
}