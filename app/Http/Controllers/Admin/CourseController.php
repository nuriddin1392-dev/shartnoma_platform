<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\PdfTemplate;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Barcha kurslar ro'yxatini ko'rsatadi.
     */
    public function index()
    {
        $courses = Course::latest()->paginate(15);
        return view('admin.courses.index', compact('courses'));
    }

    /**
     * Yangi kurs yaratish sahifasini ko'rsatadi.
     */
    public function create()
    {
        $templates = PdfTemplate::all();
        return view('admin.courses.create', compact('templates'));
    }

    /**
     * Yangi kursni ma'lumotlar bazasiga saqlaydi.
     */
    public function store(Request $request)
    {
        // --- VALIDATSIYA YANGILANDI ---
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            // Narx uchun eski cheklov qoladi
            'price' => 'required|integer|min:0|max:2147483647',
            // "hours" (soat) uchun minimal qiymat 300 qilib o'zgartirildi
            'hours' => 'required|integer|min:300|max:1000', 
            'pdf_template_id' => 'required|exists:pdf_templates,id',
        ]);

        Course::create($validatedData);

        return redirect()->route('admin.courses.index')
                         ->with('success', 'Yangi kurs muvaffaqiyatli yaratildi!');
    }

    /**
     * Mavjud kursni tahrirlash sahifasini ko'rsatadi.
     */
    public function edit(Course $course)
    {
        $templates = PdfTemplate::all();
        return view('admin.courses.edit', compact('course', 'templates'));
    }

    /**
     * Tahrirlangan kursni bazada yangilaydi.
     */
    public function update(Request $request, Course $course)
    {
        // --- VALIDATSIYA YANGILANDI ---
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0|max:2147483647',
            // "hours" (soat) uchun minimal qiymat 300 qilib o'zgartirildi
            'hours' => 'required|integer|min:300|max:1000',
            'pdf_template_id' => 'required|exists:pdf_templates,id',
        ]);

        $course->update($validatedData);

        return redirect()->route('admin.courses.index')
                         ->with('success', 'Kurs muvaffaqiyatli yangilandi!');
    }

    /**
     * Kursni bazadan o'chiradi.
     */
    public function destroy(Course $course)
    {
        $course->delete();
        
        return redirect()->route('admin.courses.index')
                         ->with('success', 'Kurs muvaffaqiyatli o\'chirildi.');
    }
}

