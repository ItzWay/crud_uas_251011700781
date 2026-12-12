<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('features', function (Blueprint $t) {
            $t->id();
            $t->string('judul', 60);
            $t->string('deskripsi', 200);
            $t->string('ikon', 40)->default('bi-stars');
            $t->string('warna', 20)->default('mangga');
            $t->unsignedSmallInteger('urutan')->default(1);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('features'); }
};
