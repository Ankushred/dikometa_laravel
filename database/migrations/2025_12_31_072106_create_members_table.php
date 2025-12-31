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
    Schema::create('members', function (Blueprint $table) {
        $table->id();
        $table->string('username', 50)->nullable()->unique(); // Marked as UNIQUE in your SQL
        $table->string('password', 255)->nullable();
        $table->string('name', 100)->nullable();
        $table->text('address')->nullable();
        $table->string('phone', 15)->nullable();
        $table->enum('status', ['Active', 'Inactive'])->default('Active');
        $table->date('joined_date')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
