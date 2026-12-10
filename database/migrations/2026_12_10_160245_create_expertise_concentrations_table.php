<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expertise_concentrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('expertise_program_id')->constrained()->cascadeOnDelete();
            $table->string('code', 50)->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['expertise_program_id', 'name']);
            $table->index(['school_id', 'expertise_program_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expertise_concentrations');
    }
};
