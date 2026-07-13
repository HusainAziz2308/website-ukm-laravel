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
        Schema::create('navbars', function (Blueprint $table) {
            $table->id();
            $table->string('label'); // Nama menu (contoh: 'Profil UKM')
            $table->string('url'); // (contoh: '/lpm')
            
            // Relasi ke tabel navbars itu sendiri untuk membuat dropdown (sub-menu)
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('navbars')
                  ->cascadeOnDelete();
                  
            $table->integer('order')->default(0); // Urutan menu dari kiri ke kanan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('navbars');
    }
};
