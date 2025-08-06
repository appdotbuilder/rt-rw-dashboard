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
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->string('full_name')->comment('Full name of the resident');
            $table->string('nik')->unique()->comment('National ID Number (NIK)');
            $table->date('date_of_birth')->comment('Date of birth');
            $table->enum('gender', ['male', 'female'])->comment('Gender of the resident');
            $table->text('address')->comment('Full address of the resident');
            $table->string('phone_number')->nullable()->comment('Phone number');
            $table->enum('family_status', ['head_of_family', 'family_member'])->comment('Family status in household');
            $table->string('occupation')->nullable()->comment('Current occupation');
            $table->enum('status', ['active', 'inactive', 'moved'])->default('active')->comment('Resident status');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('full_name');
            $table->index('nik');
            $table->index('family_status');
            $table->index('status');
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};