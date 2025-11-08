<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // <-- BAZADAN FOYDALANUVCHILARNI OLISH UCHUN
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // <-- PAROLNI HASH QILISH UCHUN
use Illuminate\Validation\Rules; // <-- VALIDATSIYA QOIDALARI UCHUN

class AdminUserController extends Controller
{
    /**
     * Barcha adminlar ro'yxatini ko'rsatish
     * URL: /admin/users (GET)
     */
    public function index()
    {
        // 1. Barcha foydalanuvchilarni bazadan olamiz
        $users = User::all(); 
        
        // 2. Ularni 'admin.users.index' shabloniga yuboramiz
        return view('admin.users.index', compact('users'));
    }

    /**
     * Yangi admin qo'shish formasini ko'rsatish
     * URL: /admin/users/create (GET)
     */
    public function create()
    {
        // Shunchaki 'admin.users.create' shablonini ochamiz
        return view('admin.users.create');
    }

    /**
     * Yangi adminni ma'lumotlar bazasiga saqlash
     * URL: /admin/users (POST)
     */
    public function store(Request $request)
    {
        // 1. Maydonlarni tekshiramiz (validatsiya)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Yangi foydalanuvchini yaratamiz
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => ($request->password),
        ]);

        // 3. Ro'yxat sahifasiga "Muvaffaqiyatli" xabari bilan qaytamiz
        return redirect()->route('admin.users.index')->with('success', 'Yangi admin muvaffaqiyatli qo\'shildi.');
    }

    /**
     * Display the specified resource.
     * Bizga bu metod kerak emas, shuning uchun bo'sh qoladi
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Adminni tahrirlash formasini ko'rsatish
     * URL: /admin/users/{user}/edit (GET)
     */
    public function edit(User $user) // Laravel avtomatik ID bo'yicha topib beradi
    {
        // Tahrirlash shablonini ochamiz va unga qaysi $user'ligini yuboramiz
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Admin ma'lumotlarini yangilash
     * URL: /admin/users/{user} (PUT/PATCH)
     */
    public function update(Request $request, User $user)
    {
        // 1. Tahrirlash uchun validatsiya
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class.',email,'.$user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()], // Parol majburiy emas
        ]);

        // 2. Ma'lumotlarni yangilaymiz
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // 3. Agar parol ham kiritilgan bo'lsa (bo'sh bo'lmasa), uni ham yangilaymiz
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        // 4. Ro'yxat sahifasiga "Muvaffaqiyatli" xabari bilan qaytamiz
        return redirect()->route('admin.users.index')->with('success', 'Admin ma\'lumotlari yangilandi.');
    }

    /**
     * Adminni o'chirish
     * URL: /admin/users/{user} (DELETE)
     */
    public function destroy(User $user)
    {
        // MUHIM: Foydalanuvchi o'zini-o'zi o'chira olmasligi kerak!
        if (auth()->id() == $user->id) {
            return back()->with('error', 'Xatolik: Siz o\'zingizni o\'chira olmaysiz!');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Admin muvaffaqiyatli o\'chirildi.');
    }
}