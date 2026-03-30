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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();

            $table->string('no_pendaftaran');
            // Format: JenisPasien/Tahun/Bulan/ID
            // Contoh: B/2026/01/1
            // B = Pasien Baru, L = Pasien Lama

            $table->unsignedBigInteger('id_client');
            $table->foreign('id_client')
                ->references('id')
                ->on('clients')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->unsignedBigInteger('id_doctor');
            $table->foreign('id_doctor')
                ->references('id')
                ->on('doctors')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->dateTime('tgl_pendaftaran');

            $table->string('nama_poli')->unique();

            $table->string('waktu_pelayanan', 11);
            // Contoh: 09.00-12.00

            $table->enum('jenis_pembiayaan', ['Umum', 'BPJS', 'Asuransi']);

            $table->integer('biaya_pendaftaran')->default(0);
            $table->integer('biaya_layanan')->default(0);

            $table->text('keluhan')->nullable();

            $table->enum('status_pendaftaran', ['Selesai', 'Batal']);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registraons');
    }
};




