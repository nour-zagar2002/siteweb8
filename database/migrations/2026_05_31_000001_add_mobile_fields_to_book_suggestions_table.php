<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('book_suggestions', function (Blueprint $table) {
            if (!Schema::hasColumn('book_suggestions', 'publisher')) {
                $table->string('publisher')->nullable()->after('isbn');
            }

            if (!Schema::hasColumn('book_suggestions', 'justification')) {
                $table->text('justification')->nullable()->after('reason');
            }

            if (!Schema::hasColumn('book_suggestions', 'librarian_response')) {
                $table->text('librarian_response')->nullable()->after('admin_note');
            }
        });
    }

    public function down(): void
    {
        Schema::table('book_suggestions', function (Blueprint $table) {
            if (Schema::hasColumn('book_suggestions', 'librarian_response')) {
                $table->dropColumn('librarian_response');
            }

            if (Schema::hasColumn('book_suggestions', 'justification')) {
                $table->dropColumn('justification');
            }

            if (Schema::hasColumn('book_suggestions', 'publisher')) {
                $table->dropColumn('publisher');
            }
        });
    }
};