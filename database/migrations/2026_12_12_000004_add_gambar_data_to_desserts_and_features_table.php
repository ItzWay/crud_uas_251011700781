<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('desserts', 'gambar_data')) {
            Schema::table('desserts', fn (Blueprint $t) => $t->longText('gambar_data')->nullable()->after('gambar'));
        }
        if (!Schema::hasColumn('features', 'gambar_data')) {
            Schema::table('features', fn (Blueprint $t) => $t->longText('gambar_data')->nullable()->after('gambar'));
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('desserts', 'gambar_data')) {
            Schema::table('desserts', fn (Blueprint $t) => $t->dropColumn('gambar_data'));
        }
        if (Schema::hasColumn('features', 'gambar_data')) {
            Schema::table('features', fn (Blueprint $t) => $t->dropColumn('gambar_data'));
        }
    }
};
