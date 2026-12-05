<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['no_str', 'no_sipp'] as $kolom) {
            DB::table('konselors')->where($kolom, '')->update([$kolom => null]);

            $ganda = DB::table('konselors')->whereNotNull($kolom)
                ->groupBy($kolom)->havingRaw('COUNT(*) > 1')->pluck($kolom);

            if ($ganda->isNotEmpty()) {
                throw new RuntimeException("Masih ada {$kolom} yang sama: " . $ganda->implode(', ') . '. Perbaiki dulu datanya.');
            }
        }

        Schema::table('konselors', function (Blueprint $table) {
            $table->unique('no_str', 'uq_konselor_no_str');
            $table->unique('no_sipp', 'uq_konselor_no_sipp');
        });
    }

    public function down(): void
    {
        Schema::table('konselors', function (Blueprint $table) {
            $table->dropUnique('uq_konselor_no_str');
            $table->dropUnique('uq_konselor_no_sipp');
        });
    }
};
