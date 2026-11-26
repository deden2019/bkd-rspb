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
        Schema::create('employees', function (Blueprint $table) {

    $table->id();

    $table->string('nik')->unique();

    $table->string('nama');

    $table->string('tempat_lahir')->nullable();

    $table->date('tanggal_lahir')->nullable();

    $table->enum('jenis_kelamin', ['L', 'P']);

    $table->string('email')->nullable();

    $table->string('telepon')->nullable();

    $table->foreignId('unit_id')->constrained();

    $table->foreignId('position_id')->constrained();

    $table->string('status_pegawai')->nullable();

    $table->date('tanggal_masuk')->nullable();

    $table->string('foto')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
