<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competency_test_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('competency_test_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assessor_id')->nullable()->constrained()->nullOnDelete();
            $table->string('result_status', 30)->default('belum_uji');
            $table->decimal('score', 5, 2)->nullable();
            $table->string('certificate_number')->nullable();
            $table->string('certificate_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['competency_test_id', 'student_id']);
            $table->index(['school_id', 'competency_test_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competency_test_participants');
    }
};
