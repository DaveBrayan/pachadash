<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recursos_coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('label', 180)->nullable();
            $table->string('discount_type', 20)->default('percent'); // percent | fixed
            $table->decimal('discount_value', 10, 2)->default(10);
            $table->decimal('min_purchase_bob', 10, 2)->default(0);
            $table->unsignedInteger('max_uses')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->unsignedInteger('per_user_limit')->default(1);
            $table->string('scope_type', 30)->default('all'); // all | categories | products
            $table->json('scope_categories')->nullable();
            $table->json('scope_products')->nullable();
            $table->date('starts_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('recursos_discounts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('badge_label', 60)->default('-20% OFF');
            $table->string('discount_type', 20)->default('percent'); // percent | fixed
            $table->decimal('discount_value', 10, 2)->default(20);
            $table->string('target_type', 30)->default('categories'); // all | categories | products
            $table->json('target_categories')->nullable();
            $table->json('target_products')->nullable();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('applied_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recursos_discounts');
        Schema::dropIfExists('recursos_coupons');
    }
};
