<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
    //     Schema::create('doctors', function (Blueprint $table) {
            // $table->id();
            // $table->string('name_doctor', 50);
            // $table->string('gelar_depan', 20)->nullable();
            // $table->string('gelar_belakang', 20)->nullable();
            // $table->string('spesialis', 20);
            // $table->enum('jk', ['L', 'P']);
            // $table->string('alamat', 255);
            // $table->string('telepon', 15);
            // $table->enum('agama', ['I', 'K']);
            // $table->string('foto', 15);
            // $table->string('image', 50);
            // $table->timestamps();
            
    //     });
    // }

    // /**
    //  * Reverse the migrations.
    //  */
    // public function down(): void
    // {
    //     Schema::dropIfExists('doctors');
    // }

    public function up(): void
{
    Schema::dropIfExists('doctors');

    Schema::create('doctors', function (Blueprint $table) {
        $table->id();
        $table->string('name_doctor', 50);
        $table->string('gelar_depan', 20)->nullable();
        $table->string('gelar_belakang', 20)->nullable();
        $table->string('spesialis', 20);
        $table->enum('jk', ['L', 'P']);
        $table->string('alamat', 255);
        $table->string('telepon', 15);
        $table->enum('agama', ['I', 'K']);
        $table->string('foto', 15);
        $table->string('image', 50);
        $table->timestamps();
    });
}

};





