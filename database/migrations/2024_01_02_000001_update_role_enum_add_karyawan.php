<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL requires re-declaring the full enum to add a value
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','kepala_cabang','karyawan') NOT NULL DEFAULT 'karyawan'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','kepala_cabang') NOT NULL DEFAULT 'admin'");
    }
};
