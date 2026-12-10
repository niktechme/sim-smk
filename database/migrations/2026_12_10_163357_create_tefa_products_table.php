<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tefa_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('expertise_concentration_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code', 100);
            $table->string('name');
            $table->string('type', 20)->default('produk');
            $table->text('description')->nullable();
            $table->decimal('price', 14, 2)->default(0);
            $table->string('unit', 50)->nullable();
            $table->string('photo_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['school_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tefa_products');
    }
};
