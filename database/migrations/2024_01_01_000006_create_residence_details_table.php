<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('residence_details', function (Blueprint $table) {
            $table->id();
            $table->text('alamat');
            $table->decimal('luas_m2', 10, 2);
            $table->string('penghuni', 150)->nullable();
            $table->string('jabatan_penghuni', 100)->nullable();
            $table->date('tanggal_mulai_huni')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('residence_details');
    }
};
