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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nombres', 150)->default('');
            $table->string('apellidos', 150)->default('');
            $table->string('name', 255);
            $table->string('cargo', 150)->nullable();
            $table->string('email', 191)->unique();
            $table->string('telefono', 50)->nullable();
            $table->string('rol', 50)->default('Investigador');
            $table->json('sistemas')->nullable();
            $table->string('permisos', 100)->default('Lectura');
            $table->string('estado', 30)->default('Activo');
            $table->string('avatar')->nullable();
            $table->string('password');
            $table->boolean('must_change_password')->default(false);
            $table->boolean('two_factor_enabled')->default(false);
            $table->string('two_factor_secret', 255)->nullable();
            $table->string('password_reset_token', 255)->nullable();
            $table->timestamp('last_password_change_at')->nullable();
            $table->timestamp('ultimo_acceso')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 191)->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
