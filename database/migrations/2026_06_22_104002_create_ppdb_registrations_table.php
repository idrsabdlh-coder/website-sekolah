<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('ppdb_registrations', function (Blueprint $table) {
        $table->id();
        $table->string('student_name');
        $table->date('student_birth_date');
        $table->enum('student_gender', ['L', 'P']);
        $table->string('previous_school')->nullable();
        $table->string('parent_name');
        $table->string('parent_phone');
        $table->string('parent_email')->nullable();
        $table->text('address');
        $table->enum('registration_path', ['reguler', 'prestasi', 'afirmasi']);
        $table->string('document_path')->nullable();
        $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppdb_registrations');
    }
};
