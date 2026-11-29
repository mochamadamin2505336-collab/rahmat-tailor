<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galeri', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('kategori');
            $table->text('details')->nullable()->after('deskripsi');
            $table->string('berkas_foto_samping')->nullable()->after('berkas_foto');
            $table->string('berkas_foto_belakang')->nullable()->after('berkas_foto_samping');
        });
    }

    public function down(): void
    {
        Schema::table('galeri', function (Blueprint $table) {
            $table->dropColumn([
                'deskripsi',
                'details',
                'berkas_foto_samping',
                'berkas_foto_belakang',
            ]);
        });
    }
};
