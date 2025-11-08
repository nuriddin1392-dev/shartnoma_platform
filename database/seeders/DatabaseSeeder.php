<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\PdfTemplate; // PdfTemplate modelini import qilamiz
use App\Models\Course; // Course modelini import qilamiz

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Standart Admin Foydalanuvchisini Yaratish
        if (User::where('email', 'nuriddin13_92@mail.ru')->doesntExist()) {
            User::create([
                'name' => 'Nuriddin', 
                'email' => 'nuriddin13_92@mail.ru',
                'password' => Hash::make('N50210akt=!!!'),
            ]);
        }

        // 2. Boshqa seederlarni chaqirish
        // Biz CourseSeeder va PdfTemplateSeeder nomlarini to'g'ridan-to'g'ri chaqirishda
        // xato chiqmasligi uchun ularni mavjud bo'lsa chaqiramiz.
        
        // Eslatma: CourseSeeder va PdfTemplateSeeder fayllari shu fayl bilan birga bo'lishi kerak.
        $this->call([
            CourseSeeder::class, // Agar CourseSeeder.php fayli mavjud bo'lsa
            PdfTemplateSeeder::class, // Agar PdfTemplateSeeder.php fayli mavjud bo'lsa
        ]);
    }
}