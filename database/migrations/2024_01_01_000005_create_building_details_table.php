<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('building_details', function (Blueprint $table) {
            $table->id();
            $table->text('alamat');
            $table->decimal('luas_m2', 10, 2);
            $table->enum('status_kepemilikan', ['Milik', 'Sewa'])->default('Milik');
            $table->integer('tahun_bangunan')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('building_details');
    }
};
