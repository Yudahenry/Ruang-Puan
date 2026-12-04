<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materi_edukasis', function (Blueprint $table) {
            // Gambar sampul yang diunggah admin (path relatif di disk "public").
            $table->string('gambar', 255)->nullable()->after('file_url');
        });
    }

    public function down(): void
    {
        Schema::table('materi_edukasis', function (Blueprint $table) {
            $table->dropColumn('gambar');
        });
    }
};
