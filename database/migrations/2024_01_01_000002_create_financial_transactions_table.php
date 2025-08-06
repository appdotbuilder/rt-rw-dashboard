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
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('transaction_date')->comment('Date of the financial transaction');
            $table->decimal('amount', 15, 2)->comment('Transaction amount');
            $table->text('description')->comment('Description of the transaction');
            $table->enum('type', ['income', 'expense'])->comment('Transaction type');
            $table->string('category')->comment('Transaction category');
            $table->string('reference_number')->nullable()->comment('Reference or receipt number');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('transaction_date');
            $table->index('type');
            $table->index('category');
            $table->index(['type', 'transaction_date']);
            $table->index(['category', 'transaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
    }
};