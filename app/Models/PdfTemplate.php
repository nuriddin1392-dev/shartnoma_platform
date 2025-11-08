<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PdfTemplate extends Model
{
    use HasFactory;

    /**
     * Ommaviy to'ldirishga (Mass Assignment) ruxsat etilgan maydonlar.
     * Bular bizning "PDF Shablon Yaratish" formamizdagi maydonlar.
     * @var array<int, string>
     */
    protected $fillable = [
        // 1. Asosiy Kontent
        'template_name',
        'body_content',
        'file_name_format',
        
        // 2. Tashqi ko'rinish (Appearance)
        'paper_size',
        'orientation',
        'font_family',
        'font_size',
        'font_color',
        'heading_color',
    ];

    /**
     * Bitta PDF shablon bir nechta Kursga tegishli bo'lishi mumkin.
     * Bitta Shablon bir nechta Kursga ega (hasMany).
     */
    public function courses()
    {
        // Bu aloqa bizga 'Kurslar' bo'limida kerak bo'ladi
        return $this->hasMany(Course::class);
    }
}

