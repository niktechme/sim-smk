<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('module', 10);
            $table->boolean('is_enabled')->default(false);
            $table->timestamps();

            $table->unique(['school_id', 'module']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_modules');
    }
};
