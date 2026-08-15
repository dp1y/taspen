<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_details', function (Blueprint $table) {
            $table->id();
            $table->string('merk', 100);
            $table->text('spesifikasi')->nullable();
            $table->string('lokasi_ruangan', 100);
            $table->string('serial_number', 100)->nullable();
            $table->date('garansi_sampai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_details');
    }
};
