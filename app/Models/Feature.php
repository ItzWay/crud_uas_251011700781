<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $fillable = ['judul', 'deskripsi', 'gambar', 'ikon', 'warna', 'urutan'];

    public const WARNA = ['mangga' => 'Mangga (oranye)', 'mint' => 'Mint (hijau)', 'pink' => 'Pink', 'lilac' => 'Lilac (ungu muda)'];

    public const IKON = [
        'bi-egg-fried' => 'Telur / bahan', 'bi-clock-history' => 'Jam / segar', 'bi-heart' => 'Hati',
        'bi-star' => 'Bintang', 'bi-stars' => 'Kilau', 'bi-cup-hot' => 'Minuman hangat',
        'bi-truck' => 'Pengantaran', 'bi-shield-check' => 'Jaminan', 'bi-gift' => 'Hadiah',
        'bi-cake2' => 'Kue', 'bi-patch-check' => 'Terpercaya', 'bi-leaf' => 'Alami',
    ];

    public function getGambarUrlAttribute(): ?string
    {
        if (!$this->gambar) return null;
        $path = ltrim($this->gambar, '/');
        if (is_file(public_path('images/' . $path))) {
            return '/images/' . $path;
        }
        return '/storage/' . $path;
    }
}
