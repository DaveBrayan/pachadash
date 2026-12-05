<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recursos_products', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 180)->unique();
            $table->string('category_slug', 120)->index();
            $table->string('category_label', 120);
            $table->string('title', 255);
            $table->text('subtitle')->nullable();
            $table->string('badge', 100)->default('PACK RECOMENDADO');
            $table->boolean('featured')->default(false);
            $table->boolean('is_top_seller')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('files_info', 120)->default('Editable Word / Excel');
            $table->string('format_label', 80)->default('Word / Excel');
            $table->string('size_label', 80)->default('Descarga 24/7');
            $table->decimal('price_bob', 10, 2)->default(0);
            $table->decimal('old_price_bob', 10, 2)->default(0);
            $table->string('discount_text', 60)->nullable();
            $table->json('features')->nullable();
            $table->json('gallery')->nullable();
            $table->json('modules')->nullable();
            $table->json('folders')->nullable();
            $table->json('bonus')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recursos_products');
    }
};
