<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel yang sudah ada dibiarkan agar datanya aman.
        if (! Schema::hasTable('user')) {
            Schema::create('user', function (Blueprint $table) {
                $table->id();
                $table->string('username')->unique();
                $table->string('password');
                $table->string('role');
            });
        }

        if (! Schema::hasTable('barang')) {
            Schema::create('barang', function (Blueprint $table) {
                $table->id();
                $table->string('kode')->unique();
                $table->string('nama');
                $table->unsignedInteger('stok')->default(0);
            });
        }
    }

    public function down(): void
    {
        // Sengaja kosong: tabel bisa saja sudah berisi data sebelum migrasi ini.
    }
};
