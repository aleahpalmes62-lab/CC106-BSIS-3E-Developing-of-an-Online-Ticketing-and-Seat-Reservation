
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM('employee', 'admin', 'passenger')
            NOT NULL DEFAULT 'employee'
        ");
    }

    public function down(): void
    {
        DB::statement("
            UPDATE users
            SET role = 'employee'
            WHERE role = 'passenger'
        ");

        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM('employee', 'admin')
            NOT NULL DEFAULT 'employee'
        ");
    }
};
