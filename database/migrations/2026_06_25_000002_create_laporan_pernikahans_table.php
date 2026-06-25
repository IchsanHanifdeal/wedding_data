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
        Schema::create('laporan_pernikahan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->date('tanggal_perkawinan');
            $table->string('nama_suami');
            $table->string('nik_suami', 16);
            $table->string('ttl_suami');
            $table->string('nama_istri');
            $table->string('nik_istri', 16);
            $table->string('ttl_istri');
            $table->string('nomor_akta_nikah')->unique();
            $table->unsignedBigInteger('id_kecamatan');
            $table->enum('status_validasi', ['pending', 'verified', 'rejected'])->default('pending');
            $table->unsignedBigInteger('validated_by')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            // Foreign Keys
            $table->foreign('id_kecamatan')->references('id_kecamatan')->on('kecamatan')->onDelete('cascade');
            $table->foreign('validated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_pernikahan');
    }
};
