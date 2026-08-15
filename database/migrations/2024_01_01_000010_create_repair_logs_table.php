<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repair_request_id')->constrained('repair_requests')->cascadeOnDelete();
            $table->string('vendor_name', 150);
            $table->date('service_date');
            $table->decimal('actual_cost', 15, 2);
            $table->string('invoice_path', 255)->nullable();
            $table->text('mechanic_notes')->nullable();
            $table->unsignedInteger('odometer_after_service')->nullable()->comment('vehicles only');
            $table->foreignId('logged_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index('service_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_logs');
    }
};
