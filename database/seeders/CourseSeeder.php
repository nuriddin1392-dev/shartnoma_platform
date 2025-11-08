<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course; // <-- Modelni import qilamiz

class CourseSeeder extends Seeder
{
    /**
     * Ma'lumotlar bazasini 4 ta asosiy kurs bilan to'ldirish.
     */
    public function run(): void
    {
        // Biz avval yaratgan 2 ta PDF shablonning ID'sini olamiz
        // (Bu yerda ID'lar 1 va 2 deb faraz qilinadi, chunki baza yangi)
        $template576_id = 1;
        $template864_id = 2;

        // 1. Psixolog 576
        Course::create([
            'name' => 'Maktabgacha ta’lim tashkiloti psixologi 576 soat',
            'price' => 3050000,
            'hours' => 576,
            'pdf_template_id' => $template576_id, // 576 soatlik shablonga bog'laymiz
        ]);

        // 2. Logoped 576
        Course::create([
            'name' => 'Maktabgacha ta’lim tashkiloti logoped 576 soat',
            'price' => 3050000,
            'hours' => 576,
            'pdf_template_id' => $template576_id, // 576 soatlik shablonga bog'laymiz
        ]);

        // 3. Tarbiyachi 864
        Course::create([
            'name' => 'Maktabgacha ta’lim tashkiloti tarbiyachisi 864 soat',
            'price' => 4300000,
            'hours' => 864,
            'pdf_template_id' => $template864_id, // 864 soatlik shablonga bog'laymiz
        ]);

        // 4. Tarbiyachi 576
        Course::create([
            'name' => 'Maktabgacha ta’lim tashkiloti tarbiyachisi 576 soat',
            'price' => 3050000,
            'hours' => 576,
            'pdf_template_id' => $template576_id, // 576 soatlik shablonga bog'laymiz
        ]);
    }
}
