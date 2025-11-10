<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('service_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_layanan');
            $table->foreign('id_layanan')->references('id')->on('services')->onUpdate('cascade')->onDelete('cascade');
            
            $table->unsignedBigInteger('id_doctor');
            $table->foreign('id_doctor')->references('id')->on('doctors')->onUpdate('cascade')->onDelete('cascade');
            
            $table->string('nama_layanan' , 255);
            $table->string('foto1') ->nullable(true);
            $table->string('foto2') ->nullable(true);
            $table->string('foto3') ->nullable(true);
            $table->string('foto4') ->nullable(true);
            $table->string('foto5') ->nullable(true);
            $table->string('biaya_layanan');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('service_schedules');
    }
};
















