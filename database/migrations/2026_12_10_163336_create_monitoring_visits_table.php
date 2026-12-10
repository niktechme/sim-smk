<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitoring_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pkl_placement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->date('visit_date');
            $table->text('notes');
            $table->string('photo_path')->nullable();
            $table->string('student_condition')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'visit_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring_visits');
    }
};
