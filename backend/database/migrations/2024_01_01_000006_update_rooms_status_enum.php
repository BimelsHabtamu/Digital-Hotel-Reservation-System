<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const STATUSES = "'available','booked','occupied','maintenance','cleaning'";

    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE rooms MODIFY COLUMN status ENUM(" . self::STATUSES . ") NOT NULL DEFAULT 'available'");
        }
        // SQLite stores ENUMs as strings — the column already accepts any string value,
        // so no DDL change is needed; the application-level enum cast handles validation.
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("UPDATE rooms SET status = 'available' WHERE status IN ('booked','cleaning')");
            DB::statement("ALTER TABLE rooms MODIFY COLUMN status ENUM('available','occupied','maintenance') NOT NULL DEFAULT 'available'");
        }
    }
};
