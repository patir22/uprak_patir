<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('laporan_absensis', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('admin_id');
            $table->unsignedInteger('guru_id');

            $table->date('tanggal_pengiriman');
            $table->timestamps();

            $table->foreign('admin_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();

            $table->foreign('guru_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_absensis');
    }
};