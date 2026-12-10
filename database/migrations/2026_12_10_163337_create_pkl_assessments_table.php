<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkl_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pkl_placement_id')->constrained()->cascadeOnDelete();
            $table->string('assessor_type', 30);
            $table->string('assessor_name')->nullable();
            $table->json('component_scores')->nullable();
            $table->decimal('overall_score', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->date('assessed_at')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'pkl_placement_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkl_assessments');
    }
};
