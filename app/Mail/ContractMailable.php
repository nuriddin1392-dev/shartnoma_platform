<?php

namespace App\Mail;

use App\Models\Contract;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; // Emaillarni fonda (navbatda) yuborish uchun
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment; // Fayl ilovasi uchun
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage; // Faylni diskdan o'qish uchun

class ContractMailable extends Mailable implements ShouldQueue // Fondan yuborishni yoqamiz
{
    use Queueable, SerializesModels;

    // Email shabloni ichida $contract o'zgaruvchisini ishlatishga ruxsat beramiz
    public $contract;

    /**
     * Yangi xabar namunasini yaratish.
     */
    public function __construct(Contract $contract)
    {
        $this->contract = $contract;
    }

    /**
     * Xabar konvertini (mavzusi, kimdan) olish.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            // Email mavzusi (Subject)
            subject: 'Shartnoma Tasdiqlandi: ' . $this->contract->contract_number,
        );
    }

    /**
     * Xabar tarkibini (HTML shablonini) olish.
     */
    public function content(): Content
    {
        return new Content(
            // resources/views/emails/contract.blade.php faylini ishlatish
            view: 'emails.contract', 
            with: [
                'contract' => $this->contract, // Shablonga ma'lumot uzatish
            ]
        );
    }

    /**
     * Xabarga ilova qilinadigan fayllarni (PDF) olish.
     */
    public function attachments(): array
    {
        $pdfPath = $this->contract->pdf_path;
        
        // Agar PDF manzil bo'sh bo'lmasa VA o'sha fayl haqiqatdan ham mavjud bo'lsa
        if ($pdfPath && Storage::disk('public')->exists($pdfPath)) {
            return [
                // O'sha faylni 'public' diskdan olib, ilova qilamiz
                Attachment::fromStorageDisk('public', $pdfPath)
                    ->as('Shartnoma_' . $this->contract->contract_number . '.pdf') 
                    ->withMime('application/pdf'),
            ];
        }
        
        return [];
    }
}