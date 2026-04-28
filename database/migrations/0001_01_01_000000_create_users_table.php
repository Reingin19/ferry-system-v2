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
        // 1. USERS TABLE - Pinaka-importante para sa Solex Argo Registration
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firstname'); 
            $table->string('lastname');  
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('gender')->nullable(); 
            $table->string('contact')->nullable(); 
            
            /* Dagdag natin ang 'usertype' para malaman kung 'admin' or 'user' ang nag-login.
               Default ay 'user' para sa mga normal passengers.
            */
            $table->string('usertype')->default('user'); 
            
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. PASSWORD RESET TOKENS
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 3. SESSIONS TABLE - Dito sinesave kung sino ang kasalukuyang naka-login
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
     * Reverse the migrations (Delete tables).
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};