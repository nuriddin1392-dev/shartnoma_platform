<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // User modelini qo'shing
use Illuminate\Support\Facades\Hash; // Hash-ni qo'shing

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Mavjud adminni tekshirish (qayta-qayta yaratmaslik uchun)
        $adminUser = User::where('email', 'nuriddin13_92@mail.ru')->first();

        if (!$adminUser) {
            User::create([
                'name' => 'Admin', // Req 6 bo'yicha 'login' maydoni
                'email' => 'nuriddin13_92@mail.ru', // Req 6 bo'yicha 'admin pochtasi'
                'password' => Hash::make('N50210akt=!!!'), // Req 8 bo'yicha parol
            ]);
        }
    }
}