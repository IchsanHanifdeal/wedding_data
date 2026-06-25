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
        Schema::create('migrasi_logs', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->integer('success_count')->default(0);
            $table->integer('fail_count')->default(0);
            $table->integer('duplicate_count')->default(0);
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            // Foreign Key
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('migrasi_logs');
    }
};
