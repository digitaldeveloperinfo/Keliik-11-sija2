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
        Schema::create('detail_service_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_servic_schedule');
            $table->foreign('id_servic_schedule')->references('id')->on('service_schedules')->onUpdate('cascade')->onDelete('cascade');
            $table->enum('nama_hari' , ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu']);
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_service_schedules');
    }
};
