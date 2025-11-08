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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number')->unique();
            $table->string('full_name');
            $table->string('passport_details', 9);
            $table->string('jshshir', 14);
            $table->string('phone', 13);
            $table->string('email')->unique();
            $table->text('address');
            $table->string('course_name');
            $table->unsignedInteger('course_price');
            $table->unsignedBigInteger('course_id')->nullable(); 
            $table->boolean('is_paid')->default(false);
            $table->string('payment_id')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
