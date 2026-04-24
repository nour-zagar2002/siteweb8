<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students_list', function (Blueprint $table) {
            $table->id();
            $table->string('student_number')->unique(); // Numéro d'inscription
            $table->string('full_name'); // Nom complet
            $table->string('email')->unique(); // Email universitaire
            $table->string('program'); // Filière (Licence, Mastère, Ingénieur)
            $table->boolean('is_registered')->default(false); // Si déjà inscrit
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students_list');
    }
};