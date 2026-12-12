<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('desserts', function (Blueprint $t) {
            $t->id('id_dessert');
            $t->string('gambar')->nullable();
            $t->string('nama_dessert', 100);
            $t->text('komposisi');
            $t->unsignedInteger('harga');
            $t->string('kategori', 50);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('desserts'); }
};
