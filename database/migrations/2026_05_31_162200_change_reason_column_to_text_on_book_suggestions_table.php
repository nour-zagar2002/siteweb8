<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `book_suggestions` MODIFY `reason` TEXT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `book_suggestions` MODIFY `reason` VARCHAR(255) NULL');
    }
};
