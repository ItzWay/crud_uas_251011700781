<?php
namespace App\Models;

use App\Models\Concerns\HasGambar;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasGambar;

    protected $fillable = ['judul', 'deskripsi', 'gambar', 'gambar_data', 'ikon', 'warna', 'urutan'];

    public const WARNA = ['mangga' => 'Mangga (oranye)', 'mint' => 'Mint (hijau)', 'pink' => 'Pink', 'lilac' => 'Lilac (ungu muda)'];

    public const IKON = [
        'bi-egg-fried' => 'Telur / bahan', 'bi-clock-history' => 'Jam / segar', 'bi-heart' => 'Hati',
        'bi-star' => 'Bintang', 'bi-stars' => 'Kilau', 'bi-cup-hot' => 'Minuman hangat',
        'bi-truck' => 'Pengantaran', 'bi-shield-check' => 'Jaminan', 'bi-gift' => 'Hadiah',
        'bi-cake2' => 'Kue', 'bi-patch-check' => 'Terpercaya', 'bi-leaf' => 'Alami',
    ];

    protected function mediaType(): string
    {
        return 'feature';
    }
}
