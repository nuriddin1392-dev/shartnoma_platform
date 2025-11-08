@extends('layouts.admin')

@section('title', 'Tizim Sozlamalari')

@section('content')

<div class="card shadow-sm border-0">
<div class="card-body p-4 p-md-5">
<h2 class="mb-4">Tizim Sozlamalari</h2>

    <!-- Muvaffaqiyat xabarlari -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <!-- Xatolik xabarlari -->
    @if ($errors->any())
        <div class="alert alert-danger">
            Iltimos, barcha kerakli maydonlarni to'g'ri to'ldiring.
        </div>
    @endif

    <!-- ===== FORM ACTION TO'G'IRLANDI ===== -->
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf

        <!-- ======================================= -->
        <!-- ======== PAYME SOZLAMALARI ======== -->
        <!-- ======================================= -->
        <h5 class="mt-4 border-bottom pb-2">Payme Sozlamalari</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-floating">
                    <input type="text" class="form-control" id="payme_merchant_id" name="payme_merchant_id" placeholder="Merchant ID"
                           value="{{ old('payme_merchant_id', $settings->payme_merchant_id ?? '6784e441320c36e44dea5448') }}">
                    <label for="payme_merchant_id">Merchant ID</label>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-floating">
                    <input type="password" class="form-control" id="payme_key" name="payme_key" placeholder="Maxfiy Kalit (Key)"
                           value="{{ old('payme_key', $settings->payme_key ?? 'IIYz#RegyMcSOwxB?dOmBeM?1ZOQSWxxC3js') }}">
                    <label for="payme_key">Maxfiy Kalit (Key)</label>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-floating">
                    <input type="text" class="form-control" id="payme_checkout_url" name="payme_checkout_url" placeholder="Checkout URL"
                           value="{{ old('payme_checkout_url', $settings->payme_checkout_url ?? 'https://checkout.paycom.uz') }}">
                    <label for="payme_checkout_url">Checkout URL</label>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                 <div class="form-floating">
                    <input type="text" class="form-control" id="payme_return_url" name="payme_return_url" placeholder="Return URL"
                           value="{{ old('payme_return_url', $settings->payme_return_url ?? 'https://shartnoma.mdomoi.uz/cart') }}">
                    <label for="payme_return_url">Return URL</label>
                </div>
            </div>
        </div>
        <hr>

        <!-- ======================================= -->
        <!-- ====== TELEGRAM BOT SOZLAMALARI ===== -->
        <!-- ======================================= -->
        <h5 class="mt-4 border-bottom pb-2">Telegram Bot Sozlamalari</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-floating">
                    <input type="password" class="form-control" id="telegram_bot_token" name="telegram_bot_token" placeholder="Bot Tokeni"
                           value="{{ old('telegram_bot_token', $settings->telegram_bot_token ?? '8486863590:AAEy7MyW2ZDZCv8er6mbIjTHs56uoKdwBBA') }}">
                    <label for="telegram_bot_token">Bot Tokeni</label>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-floating">
                    <input type="text" class="form-control" id="telegram_chat_id" name="telegram_chat_id" placeholder="Guruh/Chat ID"
                           value="{{ old('telegram_chat_id', $settings->telegram_chat_id ?? '-1003290469645') }}">
                    <label for="telegram_chat_id">Guruh/Chat ID</label>
                </div>
            </div>
        </div>
        <hr>

        <!-- ======================================= -->
        <!-- ====== SMTP (EMAIL) SOZLAMALARI ===== -->
        <!-- ======================================= -->
        <h5 class="mt-4 border-bottom pb-2">SMTP (Email) Sozlamalari</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-floating">
                    <input type="text" class="form-control" id="smtp_host" name="smtp_host" placeholder="SMTP Host"
                           value="{{ old('smtp_host', $settings->smtp_host ?? 'smtp.hostinger.com') }}">
                    <label for="smtp_host">SMTP Host</label>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-floating">
                    <input type="text" class="form-control" id="smtp_port" name="smtp_port" placeholder="SMTP Port"
                           value="{{ old('smtp_port', $settings->smtp_port ?? 465) }}">
                    <label for="smtp_port">SMTP Port</label>
                </div>
            </div>
        </div>
        
        <div class="row align-items-center mb-3">
            <div class="col-md-3">
                 <label class="form-label">Encryption (Shifrlash):</label>
            </div>
            <div class="col-md-9">
                @php
                    // Standart qiymatni 'ssl' qilib belgilaymiz (port 465 uchun)
                    $encryption = old('smtp_encryption', $settings->smtp_encryption ?? 'ssl');
                @endphp
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="smtp_encryption" id="enc_none" value="" 
                           @if($encryption == '') checked @endif>
                    <label class="form-check-label" for="enc_none">None</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="smtp_encryption" id="enc_ssl" value="ssl"
                           @if($encryption == 'ssl') checked @endif>
                    <label class="form-check-label" for="enc_ssl">SSL</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="smtp_encryption" id="enc_tls" value="tls"
                           @if($encryption == 'tls') checked @endif>
                    <label class="form-check-label" for="enc_tls">TLS</label>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-floating">
                    <input type="email" class="form-control" id="smtp_username" name="smtp_username" placeholder="SMTP Foydalanuvchi (Email)"
                           value="{{ old('smtp_username', $settings->smtp_username ?? 'noreply@mdomoi.uz') }}">
                    <label for="smtp_username">SMTP Foydalanuvchi (Email)</label>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-floating">
                    <input type="password" class="form-control" id="smtp_password" name="smtp_password" placeholder="SMTP Paroli"
                           value="{{ old('smtp_password', $settings->smtp_password ?? 'N50210akt=!!!') }}">
                    <label for="smtp_password">SMTP Paroli</label>
                </div>
            </div>
        </div>
        
        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-5">Saqlash</button>
        </div>
    </form>
</div>


</div>
@endsection