<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('cabang', 100)->nullable()->default('Cabang Kediri')->after('asset_category_id');
            $table->index('cabang');
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropIndex(['cabang']);
            $table->dropColumn('cabang');
        });
    }
};
