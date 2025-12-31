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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->integer('member_id')->nullable(); // Foreign key reference
        $table->enum('type', ['loan_out', 'loan_pay', 'saving_in', 'saving_out', 'expense']);
        $table->decimal('amount', 15, 2);
        $table->date('trans_date');
        $table->string('description', 255)->nullable();
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->integer('created_by')->nullable(); // Reference to user/member ID
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
