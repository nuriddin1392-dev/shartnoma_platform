@extends('layouts.admin')

@section('title', "Shablonni Tahrirlash: " . $pdfTemplate->template_name)

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Shablonni Tahrirlash</h2>
    <a href="{{ route('admin.pdf-templates.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Orqaga
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Xatolik!</strong> Iltimos, barcha kerakli maydonlarni to'g'ri to'ldiring.
    </div>
@endif

<form action="{{ route('admin.pdf-templates.update', $pdfTemplate->id) }}" method="POST">
    @csrf
    @method('PUT') 
    
    <div class="card shadow-sm border-0">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="content-tab" data-bs-toggle="tab" data-bs-target="#content-pane" type="button" role="tab">PDF Content</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="appearance-tab" data-bs-toggle="tab" data-bs-target="#appearance-pane" type="button" role="tab">Tashqi Ko'rinish</button>
                </li>
            </ul>
        </div>
        
        <div class="card-body p-4">
            <div class="tab-content" id="myTabContent">
                
                <div class="tab-pane fade show active" id="content-pane" role="tabpanel">
                    
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="template_name" name="template_name" 
                               value="{{ old('template_name', $pdfTemplate->template_name) }}" placeholder="Shablon Nomi" required>
                        <label for="template_name">Shablon Nomi</label>
                    </div>
                    
                    <div class="mb-3">
                        <label for="file_name_format" class="form-label">Fayl Nomi Formati</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="file_name_format" name="file_name_format" 
                                   value="{{ old('file_name_format', $pdfTemplate->file_name_format) }}" required>
                            <span class="input-group-text">.pdf</span>
                        </div>
                        <div class="form-text">Shortkodlardan foydalaning.</div>
                        
                        <div class="mt-2">
                            <span class="small me-2">Shortkod qo'shish:</span>
                            <select class="form-select form-select-sm d-inline" id="filename_shortcode_selector" style="width: 200px;">
                                <option value="">Shortkod tanlang...</option>
                                <option value="[full_name]">F.I.Sh.</option>
                                <option value="[contract_number]">Shartnoma Raqami</option>
                                <option value="[course_name]">Kurs Nomi</option>
                                <option value="[current_date_dmy]">Sana (kun.oy.yil)</option>
                                <option value="[current_year]">Joriy Yil</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pdf_body_content" class="form-label">PDF Asosiy Matni</label>
                        <div class="mb-2">
                            <label class="form-label small">Shortkodlar:</label>
                            <select class="form-select form-select-sm" id="shortcode_selector" style="width: 250px;">
                                <option value="">Shortkod tanlang...</option>
                                <option value="[full_name]">F.I.Sh. (full_name)</option>
                                <option value="[contract_number]">Shartnoma Raqami (contract_number)</option>
                                <option value="[course_name]">Kurs Nomi (course_name)</option>
                                <option value="[course_price]">Kurs Narxi (course_price)</option>
                                <option value="[passport_details]">Pasport (passport_details)</option>
                                <option value="[jshshir]">JSHSHIR (jshshir)</option>
                                <option value="[phone]">Telefon (phone)</option>
                                <option value="[email]">Email (email)</option>
                                <option value="[address]">Manzil (address)</option>
                                <option value="[current_date_dmy]">Sana (kun.oy.yil)</option>
                                <option value="[current_year]">Joriy Yil (Yil)</option>
                            </select>
                        </div>
                        <textarea id="pdf_body_content" name="body_content">
                            {{ old('body_content', $pdfTemplate->body_content) }}
                        </textarea>
                    </div>
                </div>

                <div class="tab-pane fade" id="appearance-pane" role="tabpanel">
                    <h5 class="mb-3">Tashqi Ko'rinish Sozlamalari</h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <select class="form-select" id="paper_size" name="paper_size">
                                    <option value="A4" @if(old('paper_size', $pdfTemplate->paper_size) == 'A4') selected @endif>A4 (210 x 297mm)</option>
                                    <option value="Letter" @if(old('paper_size', $pdfTemplate->paper_size) == 'Letter') selected @endif>Letter</option>
                                </select>
                                <label for="paper_size">Qog'oz O'lchami</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <select class="form-select" id="orientation" name="orientation">
                                    <option value="portrait" @if(old('orientation', $pdfTemplate->orientation) == 'portrait') selected @endif>Portret (Vertikal)</option>
                                    <option value="landscape" @if(old('orientation', $pdfTemplate->orientation) == 'landscape') selected @endif>Albom (Gorizontal)</option>
                                </select>
                                <label for="orientation">Yo'nalishi</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <select class="form-select" id="font_family" name="font_family">
                                    <option value="DejaVu Sans" @if(old('font_family', $pdfTemplate->font_family) == 'DejaVu Sans') selected @endif>DejaVu Sans (O'zbekcha)</option>
                                    <option value="Times New Roman" @if(old('font_family', $pdfTemplate->font_family) == 'Times New Roman') selected @endif>Times New Roman</option>
                                </select>
                                <label for="font_family">Shrift Oila</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="number" class="form-control" id="font_size" name="font_size" value="{{ old('font_size', $pdfTemplate->font_size) }}" placeholder="12">
                                <label for="font_size">Shrift O'lchami</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="font_color" class="form-label">Asosiy Matn Rangi</label>
                            <input type="color" class="form-control form-control-color" id="font_color" name="font_color" value="{{ old('font_color', $pdfTemplate->font_color) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="heading_color" class="form-label">Sarlavha Rangi</label>
                            <input type="color" class="form-control form-control-color" id="heading_color" name="heading_color" value="{{ old('heading_color', $pdfTemplate->heading_color) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer text-end p-3" style="background-color: #fff; border-top: 1px solid #dee2e6;">
            <button type="submit" class="btn btn-primary btn-lg px-5">O'zgarishlarni Saqlash</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.tiny.cloud/1/50bojg732k7zdkgjx3hbhs23v1su9bl9r3hpqqf6ytk10slf/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: 'textarea#pdf_body_content',
    height: 400,
    menubar: true,
    plugins: 'lists link image table code help wordcount',
    toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | bullist numlist | link image table | code'
  });
</script>

<script>
    document.getElementById('shortcode_selector').addEventListener('change', function() {
        const shortcode = this.value;
        if (shortcode) {
            if (tinymce.get('pdf_body_content')) {
                tinymce.get('pdf_body_content').execCommand('mceInsertContent', false, shortcode);
            }
            this.value = ''; // Dropdownni tozalash
        }
    });
</script>

<script>
    document.getElementById('filename_shortcode_selector').addEventListener('change', function() {
        const shortcode = this.value;
        const inputField = document.getElementById('file_name_format');
        if (shortcode) {
            const start = inputField.selectionStart;
            const end = inputField.selectionEnd;
            const text = inputField.value;
            inputField.value = text.substring(0, start) + shortcode + text.substring(end);
            inputField.selectionStart = inputField.selectionEnd = start + shortcode.length;
            inputField.focus();
            this.value = ''; // Dropdownni tozalash
        }
    });
</script>
@endpush