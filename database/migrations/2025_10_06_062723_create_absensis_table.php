<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            
            // Foreign Key (SEMESTER dan USERS sudah dibuat di urutan sebelumnya)
            $table->foreignId('semester_id')->nullable()->constrained('semesters');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            
            $table->string('nama');
            $table->string('status')->default('hadir');
            
            // Lokasi (Dibuat nullable karena migrasi 'make_location_fields_nullable' sudah dikonsolidasikan)
            $table->string('lokasi')->nullable();
            $table->string('nama_lokasi')->nullable();
            $table->string('foto')->nullable();
            
            // Keterangan (Menggantikan kolom 'catatan' yang dihapus)
            $table->text('keterangan')->nullable();
            $table->boolean('is_approved')->default(false);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};