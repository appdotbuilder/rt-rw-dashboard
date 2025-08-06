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
        Schema::create('correspondence_letters', function (Blueprint $table) {
            $table->id();
            $table->string('letter_type')->comment('Type of letter (domicile, event_permit, introduction)');
            $table->string('letter_number')->unique()->comment('Generated letter number');
            $table->foreignId('resident_id')->constrained()->onDelete('cascade');
            $table->string('recipient')->nullable()->comment('Letter recipient');
            $table->text('purpose')->comment('Purpose of the letter');
            $table->date('issue_date')->comment('Date the letter was issued');
            $table->date('valid_until')->nullable()->comment('Letter validity end date');
            $table->json('additional_data')->nullable()->comment('Additional letter-specific data');
            $table->enum('status', ['draft', 'issued', 'cancelled'])->default('draft')->comment('Letter status');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('letter_type');
            $table->index('letter_number');
            $table->index('resident_id');
            $table->index('issue_date');
            $table->index('status');
            $table->index(['letter_type', 'issue_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('correspondence_letters');
    }
};