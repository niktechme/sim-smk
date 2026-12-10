<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expertise_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('field_of_expertise_id')->constrained('field_of_expertises')->cascadeOnDelete();
            $table->string('code', 50)->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['field_of_expertise_id', 'name']);
            $table->index(['school_id', 'field_of_expertise_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expertise_programs');
    }
};
