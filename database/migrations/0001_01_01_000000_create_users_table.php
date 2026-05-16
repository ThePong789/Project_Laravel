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
        $table->foreignId('role_id')
              ->constrained('roles')
              ->cascadeOnDelete();
        $table->string('name');
        $table->string('phone')->nullable();
        $table->string('address')->nullable();
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password')->nullable();
        $table->string('profile')->nullable();
        $table->integer('is_supperadmin')->nullable()->default(0);
        $table->rememberToken();
        $table->timestamps();
        $table->softDeletes();
    });
}

public function down(): void
{
    Schema::dropIfExists('users');
}
};
