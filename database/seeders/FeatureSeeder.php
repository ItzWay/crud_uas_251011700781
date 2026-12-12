<?php
namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        if (Feature::count()) return;
        Feature::insert([
            ['judul' => 'Bahan pilihan', 'deskripsi' => 'Butter asli, cokelat murni, dan buah segar dari pemasok tetap.', 'ikon' => 'bi-egg-fried', 'warna' => 'mangga', 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Dibuat hari ini', 'deskripsi' => 'Semua menu dipanggang pagi hari dan habis di hari yang sama.', 'ikon' => 'bi-clock-history', 'warna' => 'mint', 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Takaran pas', 'deskripsi' => 'Manisnya diatur supaya enak sampai suapan terakhir.', 'ikon' => 'bi-heart', 'warna' => 'pink', 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
