<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qayta Tayyorlash Kursi uchun Onlayn To'lov</title>
    
    <!-- 1. Laravel Xavfsizlik Tokeni (JavaScript uchun juda muhim) -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- 2. Favicon (rasm manzili Laravel usulida ko'rsatildi) -->
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    
    <!-- Montserrat shrifti -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- 3. Asosiy CSS faylimiz (public/css papkasidan) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<!-- HEADER (rasm manzili Laravel usulida ko'rsatildi) -->
<header class="page-header">
    <a href="{{ url('/') }}">
        <img src="{{ asset('images/logo.webp') }}" alt="Asosiy sahifa logotipi"> 
    </a>
</header>

<!-- ASOSIY KONTEYNER -->
<div class="main-container">

    <!-- SARLAVHA QISMI -->
    <div class="header-content">
        <h1>Qayta tayyorlash kursi uchun onlayn to'lov va shartnoma olish</h1>
        <p>Maktabgacha ta'lim tizimi xodimlari enollikda qayta tayyorlash kurslari uchun shartnomani olishni yanada osonlashtiruvchi onlayn tizim orqali amalga oshirishi mumkin. Quyidagi forma orqali ma'lumotlaringizni to'ldiring va to'lovni Payme orqali tez, xavfsiz va qulay tarzda bajaring. To'lov yakunlangach, sizning shaxsiy ma'lumotlaringiz asosida tayyorlangan shartnoma avtomatik tarzda elektron shaklda taqdim etiladi.</p>
    </div>

    <!-- 
      FORMA (SHAKL) QISMI 
    -->
    <form action="{{ url('/submit-contract') }}" method="POST" class="registration-form" id="main-contract-form">
        
        <!-- 4. Laravel Xavfsizlik Tokeni (Forma ichida shart) -->
        @csrf

        <!-- QATOR 1: Familiya, Ism, Ota ismi -->
        <div class="form-row three-cols">
            <div class="form-group">
                <label for="last-name">Familiyangiz <span class="required">*</span></label>
                <input type="text" id="last-name" name="last_name" placeholder="Masalan: Anvarov" required>
            </div>
            <div class="form-group">
                <label for="first-name">Ismingiz <span class="required">*</span></label>
                <input type="text" id="first-name" name="first_name" placeholder="Masalan: Nuriddin" required>
            </div>
            <div class="form-group">
                <label for="father-name">Otangizni ismi <span class="required">*</span></label>
                <input type="text" id="father-name" name="father_name" placeholder="Masalan: Ubaydulla ogli" required>
            </div>
        </div>
        
        <!-- QATOR 2: Elektron pochta, Telefon -->
        <div class="form-row two-cols">
            <div class="form-group">
                <label for="email">Elektron pochta (shartnoma olish uchun) <span class="required">*</span></label>
                <input type="email" id="email" name="email" placeholder="sizning@pochta.uz" required>
            </div>
            <div class="form-group">
                <label for="phone">Telefon raqamingiz <span class="required">*</span></label>
                <input type="tel" id="phone" name="phone" placeholder="+998991234567" required maxlength="13">
            </div>
        </div>

        <!-- QATOR 3: Pasport, Manzil -->
        <div class="form-row two-cols">
            <div class="form-group">
                <label for="passport">Pasport Seriyasi va raqami <span class="required">*</span></label>
                <input type="text" id="passport" name="passport" placeholder="AA1234567" required maxlength="9">
            </div>
            <div class="form-group">
                <label for="address">Doimiy yashash manzilingiz (pasportdagi) <span class="required">*</span></label>
                <input type="text" id="address" name="address" placeholder="Toshkent shahar, Shayxontohur tumani..." required>
            </div>
        </div>

        <!-- QATOR 4: JSHSHIR, Kurs (STATIK QISMGA QAYTARILDI) -->
        <div class="form-row two-cols">
            <div class="form-group">
                <label for="jshshir">JSHSHIR <span class="required">*</span></label>
                <input type="text" id="jshshir" name="jshshir" placeholder="12345678901234" required maxlength="14">
            </div>
            <div class="form-group">
                <label for="course">Kurs yo'nalishini tanlang <span class="required">*</span></label>
                
                <!-- 
                  'name' "course" ga qaytarildi.
                  Ichidagi <option>lar endi qo'lda yozilgan (Statik).
                -->
                <select id="course" name="course_id" required>
                    <option value="" disabled selected>- Tanlash -</option>
                         @foreach(\App\Models\Course::all() as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                         @endforeach
                </select>
            </div>
        </div>

        <!-- ROZILIK VA TUGMA -->
        <div class="form-footer">
            <div class="checkbox-group">
                <input type="checkbox" id="agreement" name="agreement" required>
                <div>
                    <label for="agreement">Shartnoma olish maqsadida shaxsiy ma'lumotlarni qayta ishlashga roziman.</label>
                    <div class="privacy-links">
                        <!-- Laravel manzil usulidan foydalanamiz -->
                        <a href="{{ url('/offer') }}">Ommaviy oferta</a> va <a href="{{ url('/privacy') }}">Maxfiylik siyosati</a> bilan tanishib chiqdim.
                    </div>
                </div>
            </div>
            <button type="submit">To'lovga o'tish</button>
        </div>
    </form>
</div>

<!-- FOOTER (manzillar to'g'rilandi) -->
<footer class="page-footer">
    <div class="footer-logo">
        <a href="{{ url('/') }}">
            <img src="{{ asset('images/logo.webp') }}" alt="Asosiy sahifa logotipi"> 
        </a>
    </div>
    
    <div class="footer-links">
        <a href="{{ url('/offer') }}">Ommaviy oferta</a> | <a href="{{ url('/privacy') }}">Maxfiylik siyosati</a>
    </div>

    <div class="footer-copyright">
        2025 MDOMOI ©. Barcha huquqlar himoyalangan.
    </div>
</footer>

<!-- 
    JAVASCRIPT QISMI 
    Bu bizning 'ContractController'ga so'rov yuboradi
-->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('main-contract-form');
    const agreementCheckbox = document.getElementById('agreement');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const submitButton = form.querySelector('button[type="submit"]');
        submitButton.textContent = 'Yuklanmoqda...';
        submitButton.disabled = true;

        const formData = new FormData(form);

        fetch('{{ url("/submit-contract") }}', { 
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken 
            },
            body: formData,
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert(result.message);
                if (result.payment_url) window.location.href = result.payment_url;
            } else {
                alert(result.message ?? 'Xatolik yuz berdi');
            }
        })
        .catch(error => {
            console.error(error);
            alert('Server bilan bog‘lanishda xatolik');
        })
        .finally(() => {
            submitButton.textContent = 'Toʻlovga oʻtish';
            submitButton.disabled = false;
        });
    });
});
</script>


</body>
</html>

