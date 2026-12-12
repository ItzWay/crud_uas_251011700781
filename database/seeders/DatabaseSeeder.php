<?php
namespace Database\Seeders;

use App\Models\Dessert;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['username' => 'admin'], ['password' => 'admin123']);
        $this->call(FeatureSeeder::class);

        $data = [
            ['Tiramisu Klasik', 'Mascarpone, ladyfinger, espresso, kakao', 38000, 'Cake', 'desserts/lGk61oTwspSUd5KKT7Dzt0O1CI83CFDteIn5WyN2.jpg'],
            ['Croissant Almond', 'Tepung, butter, pasta almond, gula', 28000, 'Pastry', 'desserts/AIpSJPrEsr7wHsQK7XmfEosloNS5P3STALSSDG0s.jpg'],
            ['Gelato Pistachio', 'Susu, pistachio, gula, krim', 32000, 'Ice Cream', 'desserts/0r3z3qEoQGz3Yp2gPTJKRxFw1QsjtgI8cIQJk8Dc.jpg'],
            ['Panna Cotta Stroberi', 'Krim, gelatin, vanila, saus stroberi', 30000, 'Pudding', 'desserts/PnYw5fP5XExnf39t26qR7xQdf5zD1v6XHEhe9FzF.jpg'],
            ['Choco Chip Cookies', 'Tepung, cokelat chip, butter, telur', 18000, 'Cookies', 'desserts/pXScvsb02I2kmygJY2oky3jqp8Pj3UZfjqvftaP3.jpg'],
            ['Burnt Basque Cheesecake', 'Cream cheese, whipping cream, telur, vanila', 42000, 'Cake', 'desserts/basque-cheesecake.jpg'],
            ['Matcha Mille Crepe', 'Matcha Uji, krim diplomat, tepung, butter', 40000, 'Cake', 'desserts/matcha-mille-crepe.jpg'],
            ['Pain au Chocolat', 'Puff pastry, butter Prancis, dark chocolate', 26000, 'Pastry', 'desserts/pain-au-chocolat.jpg'],
            ['Cinnamon Roll Glaze', 'Brioche lembut, kayu manis, gula palem, cream glaze', 25000, 'Pastry', 'desserts/cinnamon-roll.jpg'],
            ['Gelato Dark Chocolate', 'Kakao 70%, susu segar, krim, gula tebu', 32000, 'Ice Cream', 'desserts/gelato-dark-chocolate.jpg'],
            ['Sorbet Mangga Harum', 'Mangga harum manis segar, jeruk nipis, sirup tebu', 28000, 'Ice Cream', 'desserts/sorbet-mangga.jpg'],
            ['Caramel Custard Pudding', 'Susu full cream, kuning telur, karamel bakar, vanila', 24000, 'Pudding', 'desserts/caramel-custard-pudding.jpg'],
            ['Mango Sago Creamy', 'Santan, sagu mutiara, potongan mangga, susu evaporasi', 27000, 'Pudding', 'desserts/mango-sago.jpg'],
            ['Red Velvet Cream Cookie', 'Kakao merah, cream cheese filling, white choc, butter', 22000, 'Cookies', 'desserts/red-velvet-cookie.jpg'],
            ['Matcha White Choc Cookie', 'Bubuk matcha, cokelat putih, butter, kacang macadamia', 22000, 'Cookies', 'desserts/matcha-cookie.jpg'],
        ];
        foreach ($data as [$n, $k, $h, $c, $g]) {
            Dessert::firstOrCreate(
                ['nama_dessert' => $n],
                ['komposisi' => $k, 'harga' => $h, 'kategori' => $c, 'gambar' => $g]
            );
        }
    }
}
