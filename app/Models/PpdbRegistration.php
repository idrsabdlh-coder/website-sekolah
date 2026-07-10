<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PpdbRegistration extends Model
{
    protected $fillable = [
        'student_name', 'student_birth_date', 'student_gender',
        'previous_school', 'parent_name', 'parent_phone', 'parent_email',
        'address', 'registration_path', 'document_path',
        'ijazah_path', 'kk_path', 'akte_path', 'foto_path',
        'status',
    ];

    protected $casts = [
        'student_birth_date' => 'date',
    ];

    protected static function booted()
    {
        static::deleting(function (PpdbRegistration $registration) {
            $files = [
                $registration->document_path,
                $registration->ijazah_path,
                $registration->kk_path,
                $registration->akte_path,
                $registration->foto_path,
            ];

            foreach ($files as $file) {
                if ($file && Storage::disk('public')->exists($file)) {
                    Storage::disk('public')->delete($file);
                }
            }
        });
    }
}