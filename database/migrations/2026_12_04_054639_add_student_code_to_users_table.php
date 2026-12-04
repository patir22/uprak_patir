<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'student_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('student_code', 20)->nullable()->unique();
            });
        }

        // Berikan kode permanen kepada siswa lama
        $siswas = DB::table('users')
            ->where('role', 'siswa')
            ->whereNull('student_code')
            ->get();

        foreach ($siswas as $siswa) {
            do {
                $kode = 'STD-' . Str::upper(Str::random(6));
            } while (
                DB::table('users')
                    ->where('student_code', $kode)
                    ->exists()
            );

            DB::table('users')
                ->where('id', $siswa->id)
                ->update(['student_code' => $kode]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'student_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['student_code']);
                $table->dropColumn('student_code');
            });
        }
    }
};
