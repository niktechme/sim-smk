<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workshop_tools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('workshop_id')->constrained()->cascadeOnDelete();
            $table->string('code', 100);
            $table->string('name');
            $table->string('brand')->nullable();
            $table->string('condition', 30)->default('baik');
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedSmallInteger('purchase_year')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['school_id', 'code']);
            $table->index(['school_id', 'workshop_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshop_tools');
    }
};
