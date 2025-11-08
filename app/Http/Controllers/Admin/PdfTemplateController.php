<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PdfTemplate;
use Illuminate\Http\Request;

class PdfTemplateController extends Controller
{
    /**
     * Barcha PDF shablonlari ro'yxatini ko'rsatadi.
     */
    public function index()
    {
        $templates = PdfTemplate::latest()->paginate(15);
        return view('admin.pdf-templates.index', compact('templates'));
    }

    /**
     * Yangi PDF shablon yaratish sahifasini ko'rsatadi.
     */
    public function create()
    {
        return view('admin.pdf-templates.create');
    }

    /**
     * Yangi PDF shablonni ma'lumotlar bazasiga saqlaydi.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'template_name' => 'required|string|max:255',
            'body_content' => 'required|string',
            'file_name_format' => 'required|string',
            'paper_size' => 'required|string',
            'orientation' => 'required|string',
            'font_family' => 'required|string',
            'font_size' => 'required|integer',
            'font_color' => 'required|string',
            'heading_color' => 'required|string',
        ]);

        PdfTemplate::create($validatedData);

        return redirect()->route('admin.pdf-templates.index')
                         ->with('success', 'Yangi PDF shabloni muvaffaqiyatli yaratildi!');
    }

    /**
     * Mavjud PDF shablonni tahrirlash sahifasini ko'rsatadi.
     * (GET /admin/pdf-templates/{id}/edit)
     * * BU SIZNING "TAHRIRLASH" TUGMANGIZ UCHUN
     */
    public function edit(PdfTemplate $pdfTemplate)
    {
        // Laravel avtomatik ravishda ID bo'yicha shablonni topib beradi ($pdfTemplate)
        // Biz uni tahrirlash uchun yangi HTML sahifaga yuboramiz
        return view('admin.pdf-templates.edit', compact('pdfTemplate'));
    }

    /**
     * Tahrirlangan shablonni bazada yangilaydi.
     * (PUT/PATCH /admin/pdf-templates/{id})
     * * BU SIZNING "SAQLASH ISHLAMADI" MUAMMOINGIZ UCHUN
     */
    public function update(Request $request, PdfTemplate $pdfTemplate)
    {
        $validatedData = $request->validate([
            'template_name' => 'required|string|max:255',
            'body_content' => 'required|string',
            'file_name_format' => 'required|string',
            'paper_size' => 'required|string',
            'orientation' => 'required|string',
            'font_family' => 'required|string',
            'font_size' => 'required|integer',
            'font_color' => 'required|string',
            'heading_color' => 'required|string',
        ]);

        // Topilgan shablonni yangi ma'lumotlar bilan yangilaymiz
        $pdfTemplate->update($validatedData);

        return redirect()->route('admin.pdf-templates.index')
                         ->with('success', 'Shablon muvaffaqiyatli yangilandi!');
    }

    /**
     * Shablonni bazadan o'chiradi.
     * (DELETE /admin/pdf-templates/{id})
     * * BU SIZNING "O'CHIRISH" XATOINGIZ UCHUN
     */
    public function destroy(PdfTemplate $pdfTemplate)
    {
        // Topilgan shablonni o'chiramiz
        $pdfTemplate->delete();

        return redirect()->route('admin.pdf-templates.index')
                         ->with('success', 'Shablon muvaffaqiyatli o\'chirildi.');
    }
}