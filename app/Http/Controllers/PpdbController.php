<?php

namespace App\Http\Controllers;

use App\Models\PpdbRegistration;
use Illuminate\Http\Request;

class PpdbController extends Controller
{
    public function index()
    {
        return view('ppdb');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'student_name'       => 'required|string|max:255',
        'student_birth_date' => 'required|date',
        'student_gender'     => 'required|in:L,P',
        'previous_school'    => 'nullable|string|max:255',
        'parent_name'        => 'required|string|max:255',
        'parent_phone'       => 'required|string|max:20',
        'parent_email'       => 'nullable|email|max:255',
        'address'            => 'required|string',
        'registration_path'  => 'required|in:reguler,prestasi,afirmasi',
        'formulir_file'      => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'ijazah_file'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'kk_file'            => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'akte_file'          => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'foto_file'          => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->only([
        'student_name', 'student_birth_date', 'student_gender',
        'previous_school', 'parent_name', 'parent_phone', 'parent_email',
        'address', 'registration_path',
    ]);

    $fileMap = [
        'formulir_file' => ['column' => 'document_path', 'folder' => 'ppdb-documents/formulir'],
        'ijazah_file'   => ['column' => 'ijazah_path',   'folder' => 'ppdb-documents/ijazah'],
        'kk_file'       => ['column' => 'kk_path',       'folder' => 'ppdb-documents/kk'],
        'akte_file'     => ['column' => 'akte_path',     'folder' => 'ppdb-documents/akte'],
        'foto_file'     => ['column' => 'foto_path',     'folder' => 'ppdb-documents/foto'],
    ];

    foreach ($fileMap as $inputName => $map) {
        if ($request->hasFile($inputName)) {
            $data[$map['column']] = $request->file($inputName)
                ->store($map['folder'], 'public');
        }
    }

    $data['status'] = 'pending';

    PpdbRegistration::create($data);

    return redirect()->route('ppdb.index')
        ->with('success', 'Pendaftaran berhasil! Data Anda telah tersimpan. Silakan tunggu konfirmasi dari pihak sekolah.');
}
}