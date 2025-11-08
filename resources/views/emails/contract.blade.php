<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Shartnomaning PDF varianti</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { width: 90%; margin: auto; padding: 20px; }
        .content { border-left: 5px solid #0d6efd; padding-left: 15px; }
        strong { color: #000; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Shartnomaning PDF varianti</h2>
        
        <p>Hurmatli {{ $contract->full_name }},</p>
        <p>Sizning shartnomangiz tizimda muvaffaqiyatli generatsiya qilindi. Hujjatning o'zi ushbu xatga ilova qilingan (attached).</p>
        
        <div class="content">
            <p><strong>F.I.Sh:</strong> {{ $contract->full_name }}</p>
            <p><strong>Telefon:</strong> {{ $contract->phone }}</p>
            <p><strong>Email:</strong> {{ $contract->email }}</p>
            <p><strong>Manzil:</strong> {{ $contract->address }}</p>
            <p><strong>Pasport:</strong> {{ $contract->passport_details }}</p>
            <p><strong>JSHSHIR:</strong> {{ $contract->jshshir }}</p>
            <p><strong>Kurs turi:</strong> {{ $contract->course_name }}</p>
            <p><strong>Shartnoma raqami:</strong> {{ $contract->contract_number }}/{{ $contract->created_at->format('Y') }}</p>
            <p><strong>Sana:</strong> {{ $contract->created_at->format('d.m.Y') }}</p>
        </div>
        
        <p style="margin-top: 30px;">Hurmat bilan,<br>
        Maktabgacha ta'lim tashkilotlari instituti
        </p>
    </div>
</body>
</html>