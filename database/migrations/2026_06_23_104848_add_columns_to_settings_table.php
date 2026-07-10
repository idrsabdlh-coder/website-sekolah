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
    Schema::table('settings', function (Blueprint $table) {
        $table->string('label')->nullable()->after('key');
        $table->string('type')->default('text')->after('label');
        $table->string('group')->nullable()->after('type');
    });
    }

    public function down(): void
    {
    Schema::table('settings', function (Blueprint $table) {
        $table->dropColumn(['label', 'type', 'group']);
    });
    }
};
