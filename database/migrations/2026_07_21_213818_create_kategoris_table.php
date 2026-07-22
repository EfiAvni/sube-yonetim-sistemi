<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategoris', function (Blueprint $table) {
            $table->id();
            $table->string('donem_id');
            $table->string('kategori_key'); // e.g., 'k1', 'k2'
            $table->integer('sira');
            $table->string('ad');
            $table->float('puan_max');
            $table->float('hedef');
            $table->string('hedef_tip'); // 'sabit' or 'uye_oran'
            $table->string('aciklama')->nullable();
            $table->timestamps();
            
            $table->foreign('donem_id')->references('id')->on('donems')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategoris');
    }
};