<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('puanlamas', function (Blueprint $table) {
            $table->id();
            $table->string('donem_id');
            $table->string('sube_id');
            // veriler: { "01": { "<kategori.id>": deger }, ... } — aylık/kategori puanları tek JSON'da
            $table->json('veriler')->nullable();
            $table->timestamps();

            $table->unique(['donem_id', 'sube_id']);
            $table->foreign('donem_id')->references('id')->on('donems')->onDelete('cascade');
            $table->foreign('sube_id')->references('id')->on('subes')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('puanlamas');
    }
};
