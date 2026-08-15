<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_details', function (Blueprint $table) {
            $table->id();
            $table->string('plat_nomor', 15)->unique();
            $table->string('merk_tipe', 100);
            $table->unsignedInteger('odometer_km')->default(0);
            $table->enum('status_kepemilikan', ['Milik', 'Sewa'])->default('Milik');
            $table->unsignedInteger('km_service_interval')->default(5000)->comment('service every X km');
            $table->unsignedInteger('last_service_km')->default(0);
            $table->year('tahun_pembuatan')->nullable();
            $table->string('warna', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_details');
    }
};
