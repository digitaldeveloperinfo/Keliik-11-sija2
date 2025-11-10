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
        Schema::create('about', function (Blueprint $table) {
            $table->id();
            $table->text('deskripsi');
            $table->string('foto_jumbotron');
            $table->string('foto1') -> nullable(true);
            $table->string('foto2') -> nullable(true);
            $table->string('foto3') -> nullable(true);
            $table->string('foto4') -> nullable(true);
            $table->string('foto5') -> nullable(true);
            $table->string('foto6') -> nullable(true);
            $table->string('foto7') -> nullable(true);
            $table->string('foto8') -> nullable(true);
            $table->string('foto9') -> nullable(true);
            $table->string('foto10') -> nullable(true);

            $table->string('kota_kantor')->nullable(true);
            $table->string('alamat_kantor') -> nullable(true);
            $table->string('telp_kantor', 15) -> nullable(true);
            $table->string('email_kantor') -> nullable(true);

            $table->string('kota_poliklinik1') -> nullable(true);
            $table->string('alamat_poliklinik1') -> nullable(true);
            $table->string('telp_poliklinik1', 15) -> nullable(true);
            $table->string('email_poliklinik1') -> nullable(true);

            $table->string('kota_poliklinik2') -> nullable(true);
            $table->string('alamat_poliklinik2') -> nullable(true);
            $table->string('telp_poliklinik2', 15) -> nullable(true);
            $table->string('email_poliklinik2') -> nullable(true);

            $table->string('kota_poliklinik3') -> nullable(true);
            $table->string('alamat_poliklinik3') -> nullable(true); 
            $table->string('telp_poliklinik3', 15) -> nullable(true);
            $table->string('email_poliklinik3') -> nullable(true);

            $table->string('kota_poliklinik4') -> nullable(true);
            $table->string('alamat_poliklinik4') -> nullable(true);
            $table->string('telp_poliklinik4', 15) -> nullable(true);
            $table->string('email_poliklinik4') -> nullable(true);

            $table->string('kota_poliklinik5') -> nullable(true);
            $table->string('alamat_poliklinik5') -> nullable(true);
            $table->string('telp_poliklinik5', 15) -> nullable(true);
            $table->string('email_poliklinik5') -> nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about');
    }
};
