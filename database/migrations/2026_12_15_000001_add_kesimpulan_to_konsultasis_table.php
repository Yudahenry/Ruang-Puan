<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('konsultasis', function (Blueprint $table) {
            if (! Schema::hasColumn('konsultasis', 'gambaran_kondisi')) {
                $table->text('gambaran_kondisi')->nullable();
            }
            if (! Schema::hasColumn('konsultasis', 'kesimpulan')) {
                $table->text('kesimpulan')->nullable();
            }
            if (! Schema::hasColumn('konsultasis', 'saran_tindak_lanjut')) {
                $table->text('saran_tindak_lanjut')->nullable();
            }
            if (! Schema::hasColumn('konsultasis', 'rujukan')) {
                $table->string('rujukan', 50)->nullable();
            }
            if (! Schema::hasColumn('konsultasis', 'kesimpulan_at')) {
                $table->timestamp('kesimpulan_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('konsultasis', function (Blueprint $table) {
            $table->dropColumn(['gambaran_kondisi', 'kesimpulan', 'saran_tindak_lanjut', 'rujukan', 'kesimpulan_at']);
        });
    }
};
