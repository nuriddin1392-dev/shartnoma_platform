<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    /**
     * Ommaviy to'ldirishga (Mass Assignment) ruxsat etilgan maydonlar.
     * Bular bizning formamizdagi va migratsiyamizdagi maydonlar.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'contract_number',
        'full_name',
        'passport_details',
        'jshshir',
        'phone',
        'email',
        'address',
        'course_id',
        'course_name',
        'course_price',
        'is_paid',
        'status', // <-- MANA SHU QATORNI QO'SHING
        'pdf_path',
    ];
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}