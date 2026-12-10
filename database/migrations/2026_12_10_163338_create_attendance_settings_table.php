<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('student_mode', 20)->default('harian');
            $table->boolean('teacher_location_validation_enabled')->default(false);
            $table->unsignedInteger('teacher_location_radius_meters')->nullable();
            $table->time('check_in_start')->nullable();
            $table->time('check_in_end')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_settings');
    }
};
