<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 80)->unique();
            $table->string('tipo', 50)->default('general')->index();
            $table->string('tipo_nombre', 150)->nullable();
            $table->string('cliente_nombre', 190);
            $table->string('cliente_email', 190)->nullable();
            $table->string('cliente_telefono', 60)->nullable();
            $table->string('cliente_empresa', 190)->nullable();
            $table->string('departamento', 100)->nullable();
            $table->string('cargo', 100)->nullable();
            $table->string('total', 60)->default('0.00');
            $table->json('items')->nullable();
            $table->text('detalles')->nullable();
            $table->string('estado', 30)->default('pendiente')->index();
            $table->boolean('email_enviado')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};
