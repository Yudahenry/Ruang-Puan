<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('pengguna', 'konselor', 'admin', 'instansi') NOT NULL DEFAULT 'pengguna'");
        } else {
            // SQLite / PostgreSQL fallback
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 30)->default('pengguna')->change();
            });
        }
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('pengguna', 'konselor', 'admin') NOT NULL DEFAULT 'pengguna'");
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 30)->default('pengguna')->change();
            });
        }
    }
};
