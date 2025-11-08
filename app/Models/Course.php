<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PdfTemplate;

class Course extends Model
{
    use HasFactory;

    /**
     * Ommaviy to'ldirishga (Mass Assignment) ruxsat etilgan maydonlar.
     * Bular bizning Admin Panel formamizdagi maydonlar.
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'price',
        'hours',
        'pdf_template_id', // Bu kurs qaysi PDF shablonga bog'lanishi
    ];

    /**
     * Bu kurs qaysi PDF shabloniga tegishli ekanligini aniqlovchi aloqa.
     * Bitta Kurs bitta Shablonga tegishli (belongsTo).
     */
    public function pdfTemplate()
    {
        return $this->belongsTo(PdfTemplate::class);
    }
}

