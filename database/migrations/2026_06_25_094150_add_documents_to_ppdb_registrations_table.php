<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->string('ijazah_path')->nullable()->after('document_path');
            $table->string('kk_path')->nullable()->after('ijazah_path');
            $table->string('akte_path')->nullable()->after('kk_path');
            $table->string('foto_path')->nullable()->after('akte_path');
        });
    }

    public function down(): void
    {
        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->dropColumn(['ijazah_path', 'kk_path', 'akte_path', 'foto_path']);
        });
    }
};