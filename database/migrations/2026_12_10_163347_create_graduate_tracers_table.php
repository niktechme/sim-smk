<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('graduate_tracers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('graduation_year');
            $table->string('employment_status', 50);
            $table->string('employer_name')->nullable();
            $table->string('study_institution')->nullable();
            $table->string('salary_range')->nullable();
            $table->text('notes')->nullable();
            $table->date('surveyed_at')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'graduation_year']);
            $table->index(['school_id', 'graduation_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('graduate_tracers');
    }
};
