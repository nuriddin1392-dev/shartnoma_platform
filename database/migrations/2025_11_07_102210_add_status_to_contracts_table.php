<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('contracts', function (Blueprint $table) {
        // 0=Kutilmoqda, 1=To'langan, 2=Rad etilgan
        $table->tinyInteger('status')->default(0)->after('is_paid');
    });
}
};
