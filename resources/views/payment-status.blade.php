<!DOCTYPE html>

<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>To'lov Holati</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Ikonkalari -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
:root {
/* Sizning 15px radiusli dizayningiz /
--bs-border-radius: 15px;
--bs-border-radius-sm: 10px;
--bs-border-radius-lg: 20px;
}
body {
background-color: #f8f9fa; / Asosiy sahifa foni bilan bir xil /
display: flex;
align-items: center;
justify-content: center;
min-height: 100vh;
}
.status-card {
max-width: 600px; / Oynaning maksimal kengligi /
width: 100%;
margin: 2rem auto;
border: none;
box-shadow: 0 4px 12px rgba(0,0,0,0.05); / Yengil soya /
}
.status-icon {
font-size: 5rem; / Katta ikonka */
line-height: 1;
}
</style>
</head>
<body>

<div class="container">
    
    <!-- 
        Bizning marshrutimiz (routes/web.php) bu shablonga 'status' o'zgaruvchisini yuboradi.
        U 'success' (muvaffaqiyatli) yoki 'failure' (xatolik) bo'lishi mumkin.
    -->

    @if ($status == 'success')
        
        <!-- ================================= -->
        <!-- ===== 1. MUVAFFAQIYATLI HOLAT ===== -->
        <!-- ================================= -->
        <div class="card status-card text-center shadow-sm">
            <div class="card-body p-4 p-md-5">
                
                <!-- Yashil tasdiqlash ikonlasi -->
                <i class="bi bi-check-circle-fill text-success status-icon mb-4 d-block"></i>
                
                <h1 class="h3 mb-3">To'lov muvaffaqiyatli amalga oshirildi!</h1>
                
                <p class="text-muted mb-4">
                    Sizning <strong>{{ $contractNumber }}</strong> raqamli shartnomangiz (PDF) tayyorlanmoqda va bir necha daqiqa ichida <strong>{{ $email }}</strong> elektron pochtangizga yuboriladi.
                </p>
                
                <!-- Ma'lumotlar ro'yxati -->
                <ul class="list-group list-group-flush mb-4 text-start">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Holat:</span>
                        <span class="badge bg-success">Tasdiqlandi</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Shartnoma raqami:</span>
                        <strong>{{ $contractNumber }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Pochta manzili:</span>
                        <strong>{{ $email }}</strong>
                    </li>
                </ul>

                <p class="text-muted small">
                    Agar 10 daqiqa ichida xatni olmasangiz, iltimos, spam-papkasini tekshiring yoki biz bilan bog'laning.
                </p>

                <!-- Bosh sahifaga qaytish tugmasi -->
                <a href="{{ route('home') }}" class="btn btn-primary btn-lg w-100 mt-3">
                    Bosh sahifaga qaytish
                </a>
            </div>
        </div>

    @else

        <!-- ================================= -->
        <!-- ===== 2. XATOLIK HOLATI ===== -->
        <!-- ================================= -->
        <div class="card status-card text-center shadow-sm">
            <div class="card-body p-4 p-md-5">
                
                <!-- Qizil xatolik ikonlasi -->
                <i class="bi bi-x-circle-fill text-danger status-icon mb-4 d-block"></i>
                
                <h1 class="h3 mb-3">To'lovda xatolik yuz berdi</h1>
                
                <p class="text-muted mb-4">
                    Afsuski, to'lovni amalga oshirib bo'lmadi. 
                    <strong>Xavotir olmang, sizning hisobingizdan pul yechilmadi.</strong>
                </p>
                
                <ul class="list-group list-group-flush mb-4 text-start">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Holat:</span>
                        <span class="badge bg-danger">Rad etildi</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Sabab:</span>
                        <strong>(To'lov tizimi tomonidan rad etildi)</strong>
                    </li>
                </ul>

                <p class="text-muted small">
                    Iltimos, bank kartangiz ma'lumotlarini tekshiring, hisobingizda yetarli mablag' borligiga ishonch hosil qiling va qaytadan urinib ko'ring.
                </p>

                <!-- Qayta urinish (Bosh sahifaga) tugmasi -->
                <a href="{{ route('home') }}" class="btn btn-secondary btn-lg w-100 mt-3">
                    Qaytadan urinib ko'rish
                </a>
            </div>
        </div>

    @endif

</div>


</body>
</html>