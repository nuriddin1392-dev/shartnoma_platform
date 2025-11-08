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
        Schema::create('pdf_templates', function (Blueprint $table) {
            $table->id();
            
            // 1. Asosiy Kontent
            $table->string('template_name'); // Shablon nomi (masalan, "576 soatlik asosiy shablon")
            $table->longText('body_content'); // HTML va Shortkodlar saqlanadigan joy (Vizual redaktor uchun)
            $table->string('file_name_format')->default('[contract_number]_[full_name]'); // Fayl nomi formati

            
            // 2. Tashqi ko'rinish (Appearance) sozlamalari
            $table->string('paper_size')->default('A4'); // Qog'oz o'lchami
            $table->string('orientation')->default('portrait'); // Portret yoki Albom
            $table->string('font_family')->default('Arial');
            $table->unsignedInteger('font_size')->default(14); // Shrift o'lchami
            $table->string('font_color')->default('#000000'); // Asosiy rang
            $table->string('heading_color')->default('#000000'); // Sarlavha rangi
            
            // Watermark va PDF Parol (sizning talabingizga binoan olib tashlandi)
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdf_templates');
    }
};
