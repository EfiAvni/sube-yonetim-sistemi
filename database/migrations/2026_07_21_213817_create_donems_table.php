<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donems', function (Blueprint $table) {
            $table->string('id')->primary(); // donem_teskilatlanma_1775024736
            $table->string('ad');
            $table->integer('yil');
            $table->string('tipi'); // '12' or 'ozel'
            $table->json('secili_aylar')->nullable();
            $table->string('birim');
            $table->string('durum')->default('AÇIK');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donems');
    }
};
