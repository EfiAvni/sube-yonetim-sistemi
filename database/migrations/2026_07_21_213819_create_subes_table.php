<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subes', function (Blueprint $table) {
            $table->string('id')->primary(); // sube_1775024752_816
            $table->string('sube_adi');
            $table->string('tip'); // yurtici, yurtdisi
            $table->string('ulke')->nullable();
            $table->string('il')->nullable();
            $table->string('ilce')->nullable();
            $table->string('sehir')->nullable();
            $table->integer('uye_sayisi')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subes');
    }
};
