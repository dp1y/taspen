<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->enum('schedule_type', ['time_based', 'distance_based'])->default('time_based');
            $table->unsignedInteger('interval_months')->nullable()->comment('for time_based');
            $table->unsignedInteger('interval_km')->nullable()->comment('for distance_based');
            $table->date('next_service_date')->nullable();
            $table->unsignedInteger('next_service_km')->nullable();
            $table->timestamp('last_serviced_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedTinyInteger('early_warning_days')->default(7);
            $table->timestamp('notified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'next_service_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_schedules');
    }
};
