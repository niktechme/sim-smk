<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkl_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pkl_placement_id')->constrained()->cascadeOnDelete();
            $table->date('journal_date');
            $table->text('activities');
            $table->string('photo_path')->nullable();
            $table->string('location_name')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('industry_validation_status', 30)->default('menunggu');
            $table->dateTime('industry_validated_at')->nullable();
            $table->text('industry_notes')->nullable();
            $table->string('school_validation_status', 30)->default('menunggu');
            $table->text('school_notes')->nullable();
            $table->string('validation_token')->nullable()->unique();
            $table->timestamps();

            $table->unique(['pkl_placement_id', 'journal_date']);
            $table->index(['school_id', 'journal_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkl_journals');
    }
};
