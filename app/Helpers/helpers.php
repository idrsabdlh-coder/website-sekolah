<?php

use App\Models\Setting;

if (!function_exists('get_setting')) {
    function get_setting($key, $default = null)
    {
        try {
            $setting = Setting::where('key', $key)->first();
            return ($setting && !is_null($setting->value)) ? $setting->value : $default;
        } catch (\Exception $e) {
            return $default;
        }
    }
}