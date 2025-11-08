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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Kurs nomi (masalan, "Maktabgacha ta’lim... 576 soat")
            $table->unsignedInteger('price'); // Narxi (masalan, 6100000)
            $table->unsignedInteger('hours'); // Soati (masalan, 576)
            
            // Bu kurs qaysi PDF shabloniga bog'lanishi uchun
            $table->unsignedBigInteger('pdf_template_id')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
