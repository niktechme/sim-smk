<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('code', 100);
            $table->string('name');
            $table->string('grade_level', 10)->nullable();
            $table->decimal('amount', 14, 2)->default(0);
            $table->timestamps();

            $table->unique(['school_id', 'academic_year_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_types');
    }
};
