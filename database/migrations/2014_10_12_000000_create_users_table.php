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
        $table->id(); // int(11) AUTO_INCREMENT
        $table->string('username', 50)->nullable();
        $table->string('password', 255)->nullable();
        $table->string('role', 20)->default('admin');
        $table->enum('status', ['Active', 'Inactive'])->default('Active');
        $table->timestamps(); // Adds created_at and updated_at (Best practice in Laravel)
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
