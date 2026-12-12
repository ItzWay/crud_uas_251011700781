<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dessert extends Model
{
    protected $table = 'desserts';
    protected $primaryKey = 'id_dessert';
    protected $fillable = ['gambar', 'nama_dessert', 'komposisi', 'harga', 'kategori'];

    public const KATEGORI = ['Cake', 'Pastry', 'Ice Cream', 'Pudding', 'Cookies'];

    public function getGambarUrlAttribute(): ?string
    {
        if (!$this->gambar) return null;
        $path = ltrim($this->gambar, '/');
        if (is_file(public_path('images/' . $path))) {
            return '/images/' . $path;
        }
        return '/storage/' . $path;
    }

    public function getGambarPathAttribute(): ?string
    {
        if (!$this->gambar) return null;
        $path = ltrim($this->gambar, '/');
        foreach ([storage_path('app/public/' . $path), public_path('images/' . $path), public_path('storage/' . $path)] as $candidate) {
            if (is_file($candidate)) return $candidate;
        }
        return null;
    }

    /**
     * Pecah komposisi menjadi daftar bahan bersih.
     */
    public function getBahanListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->komposisi))));
    }

    /**
     * Ringkasan resep, estimasi waktu, dan langkah pembuatan per menu/kategori.
     */
    public function getResepDetailAttribute(): array
    {
        $byName = [
            'Tiramisu Klasik' => [
                'ringkas' => 'Ladyfinger direndam espresso lalu dilapisi krim mascarpone dan taburan kakao.',
                'waktu' => 'Disajikan dingin (set 4 jam)',
                'langkah' => [
                    'Kocok kuning telur dan gula hingga pucat lembut, lalu lipat ke dalam mascarpone dingin.',
                    'Kocok whipping cream hingga soft peak dan campurkan perlahan agar tekstur tetap ringan.',
                    'Celupkan ladyfinger singkat ke dalam espresso hangat, susun di wadah, lalu lapisi krim mascarpone secara bergantian.',
                    'Dinginkan minimal 4 jam sebelum ditaburi bubuk kakao murni sesaat sebelum disajikan.',
                ],
            ],
            'Croissant Almond' => [
                'ringkas' => 'Croissant panggang renyah diisi frangipane almond manis dengan taburan irisan almond.',
                'waktu' => 'Dipanggang 180°C selama 15 menit',
                'langkah' => [
                    'Kocok butter suhu ruang, gula, telur, dan pasta almond hingga menjadi krim frangipane lembut.',
                    'Belah croissant butter melintang, oles tipis sirup gula, lalu isi bagian tengah dengan krim almond.',
                    'Tutup kembali, olesi sisa krim di bagian atas, dan taburi irisan almond serta gula halus.',
                    'Panggang pada suhu 180°C selama 12–15 menit sampai permukaan keemasan dan renyah.',
                ],
            ],
            'Gelato Pistachio' => [
                'ringkas' => 'Base susu dan krim dimasak perlahan bersama pasta pistachio panggang lalu di-churn lambat.',
                'waktu' => 'Churn lambat & aging 12 jam',
                'langkah' => [
                    'Sangrai kacang pistachio kupas lalu haluskan menjadi pasta kental bersama sedikit gula.',
                    'Panaskan susu segar, krim, dan gula hingga larut hangat (tanpa mendidih), lalu aduk pasta pistachio.',
                    'Saring adonan dan diamkan semalaman di kulkas agar rasa pistachio menyatu sempurna.',
                    'Proses dalam mesin gelato berkecepatan rendah hingga lembut padat dan sajikan dengan pistachio cincang.',
                ],
            ],
            'Panna Cotta Stroberi' => [
                'ringkas' => 'Krim vanila direbus ringan dengan gelatin lalu disiram saus compote stroberi segar.',
                'waktu' => 'Set dingin 4 jam',
                'langkah' => [
                    'Rendam gelatin di air dingin hingga mengembang.',
                    'Panaskan krim kental, susu, gula, dan ekstrak vanila hingga mulai bergelembung di tepi panci.',
                    'Matikan api, masukkan gelatin hingga larut sempurna, tuang ke cetakan, lalu dinginkan 4 jam.',
                    'Masak potongan stroberi segar dengan sedikit gula dan perasan lemon sebagai saus siraman saat disajikan.',
                ],
            ],
            'Choco Chip Cookies' => [
                'ringkas' => 'Adonan butter & gula palem dipanggang hingga tepian renyah dengan bagian tengah chewy.',
                'waktu' => 'Panggang 175°C selama 11 menit',
                'langkah' => [
                    'Kocok butter lunak bersama gula palem dan gula pasir hingga mengilap, lalu masukkan telur dan vanila.',
                    'Ayak tepung dan sedikit baking soda, campur rata lalu lipat bersama dark chocolate chips.',
                    'Dinginkan adonan 30 menit agar rasa karamel lebih terasa dan bentuk tetap tebal saat dipanggang.',
                    'Panggang di suhu 175°C selama 10–12 menit hingga pinggiran keemasan dan bagian tengah tetap lembut.',
                ],
            ],
            'Burnt Basque Cheesecake' => [
                'ringkas' => 'Adonan cream cheese lembut dipanggang suhu tinggi untuk lapisan karamel khas dan tengah creamy.',
                'waktu' => 'Panggang 220°C selama 28 menit',
                'langkah' => [
                    'Kocok cream cheese suhu ruang dan gula hingga benar-benar halus tanpa gumpalan.',
                    'Masukkan telur satu per satu, disusul whipping cream, ekstrak vanila, dan sedikit tepung.',
                    'Tuang ke loyang berlapiskan baking paper berlipat tanpa alas biskuit.',
                    'Panggang di suhu tinggi 220°C selama 25–30 menit hingga permukaan kecokelatan karamel, lalu dinginkan sebelum dipotong.',
                ],
            ],
            'Matcha Mille Crepe' => [
                'ringkas' => 'Tumpukan 20 lapis crepe tipis berlapis krim diplomat matcha Uji dan taburan bubuk matcha.',
                'waktu' => 'Disajikan dingin (set 3 jam)',
                'langkah' => [
                    'Campur telur, susu, tepung, butter leleh, dan bubuk matcha Uji; saring agar adonan licin.',
                    'Masak selapis demi selapis crepe tipis di wajan datar anti lengket lalu dinginkan seluruh lembarannya.',
                    'Kocok krim diplomat matcha hingga ringan dan kokoh.',
                    'Susun bergantian crepe dan olesan krim tipis merata, dinginkan 3 jam, lalu taburi matcha sebelum disajikan.',
                ],
            ],
            'Pain au Chocolat' => [
                'ringkas' => 'Adonan pastry berlaminasi butter Prancis menggulung batang dark chocolate hingga berlapis renyah.',
                'waktu' => 'Laminasi & panggang 190°C',
                'langkah' => [
                    'Siapkan adonan ragi dingin dan lakukan lipatan laminasi bersama lembaran butter Prancis hingga berlapis.',
                    'Potong adonan memanjang, letakkan dua batang dark chocolate di dalamnya, lalu gulung rapi.',
                    'Diamkan hingga mengembang dua kali lipat dan olesi tipis kuning telur.',
                    'Panggang di suhu 190°C selama 16–18 menit sampai lapisan mengembang renyah dan cokelat meleleh di dalam.',
                ],
            ],
            'Cinnamon Roll Glaze' => [
                'ringkas' => 'Roti brioche gulung kayu manis & gula palem dipanggang empuk lalu disiram cream cheese glaze.',
                'waktu' => 'Panggang 180°C selama 22 menit',
                'langkah' => [
                    'Uleni adonan brioche berbahan butter dan susu hingga elastis, lalu istirahatkan sampai mengembang.',
                    'Gilas persegi, olesi butter lembut, dan taburi campuran gula palem serta bubuk kayu manis.',
                    'Gulung rapat, potong setebal 4 cm, tata di loyang, lalu proofing kedua selama 30 menit.',
                    'Panggang di suhu 180°C selama 20–22 menit dan siram dengan cream cheese glaze selagi masih hangat.',
                ],
            ],
            'Gelato Dark Chocolate' => [
                'ringkas' => 'Kakao 70% dilelehkan ke dalam susu & krim segar, menghasilkan gelato pekat namun lembut.',
                'waktu' => 'Churn lambat & aging 12 jam',
                'langkah' => [
                    'Panaskan susu segar, krim, dan gula tebu hingga gula larut sempurna.',
                    'Tuang perlahan ke cincangan dark chocolate 70% dan kakao bubuk, lalu aduk hingga mengilap rata.',
                    'Dinginkan adonan di kulkas minimal 8–12 jam agar emulsi stabil.',
                    'Putar perlahan di mesin gelato hingga bertekstur padat halus dan sajikan dengan serutan cokelat.',
                ],
            ],
            'Sorbet Mangga Harum' => [
                'ringkas' => 'Puree mangga harum manis segar dibekukan bersama sirup tebu dan perasan jeruk nipis.',
                'waktu' => 'Tanpa susu, disajikan beku segar',
                'langkah' => [
                    'Rebus air dan gula tebu sebentar menjadi simple syrup, lalu dinginkan.',
                    'Haluskan daging mangga harum manis matang bersama perasan jeruk nipis hingga lembut.',
                    'Campurkan puree mangga dan sirup dingin, saring agar seratnya halus.',
                    'Bekukan sambil diaduk dalam mesin sorbet hingga bertekstur lembut menyegarkan.',
                ],
            ],
            'Caramel Custard Pudding' => [
                'ringkas' => 'Karamel gula bakar dituang ke dasar cetakan lalu dikukus pelan dengan custard susu & kuning telur.',
                'waktu' => 'Kukus pelan / au bain-marie',
                'langkah' => [
                    'Masak gula dan sedikit air hingga berwarna amber karamel, tuang cepat ke dasar ramekin.',
                    'Hangatkan susu full cream bersama ekstrak vanila, lalu tuang perlahan ke kocokan kuning telur dan gula.',
                    'Saring adonan dua kali agar pudding benar-benar halus tanpa gelembung udara.',
                    'Panggang dengan metode rendam air panas (au bain-marie) di suhu 150°C selama 35 menit, lalu dinginkan.',
                ],
            ],
            'Mango Sago Creamy' => [
                'ringkas' => 'Perpaduan sagu mutiara kenyal, kuah santan-susu evaporasi, puree mangga, dan potongan buah segar.',
                'waktu' => 'Disajikan dingin',
                'langkah' => [
                    'Rebus sagu mutiara hingga bening seluruhnya, bilas air matang dingin agar tidak menggumpal.',
                    'Blender sebagian daging mangga dengan susu evaporasi dan sedikit santan matang hingga menjadi kuah kental.',
                    'Campurkan kuah mangga, sagu mutiara, dan sisa santan dingin ke dalam mangkuk saji.',
                    'Beri topping potongan mangga segar di atasnya dan simpan dingin sebelum dinikmati.',
                ],
            ],
            'Red Velvet Cream Cookie' => [
                'ringkas' => 'Cookie cokelat merah lembut berisi cream cheese dingin di tengah dan taburan white chocolate.',
                'waktu' => 'Panggang 175°C selama 12 menit',
                'langkah' => [
                    'Bekukan bulatan kecil cream cheese manis sebagai isian agar tidak meleleh berlebih saat dipanggang.',
                    'Kocok butter dan gula, tambahkan telur, kakao merah, tepung, dan white chocolate chips.',
                    'Bungkus isian cream cheese beku dengan adonan cookie hingga tertutup rapat.',
                    'Panggang pada suhu 175°C selama 11–13 menit agar bagian luar kokoh dan isian tetap lumer lembut.',
                ],
            ],
            'Matcha White Choc Cookie' => [
                'ringkas' => 'Cookie renyah-lembut beraroma matcha dengan potongan cokelat putih dan kacang macadamia panggang.',
                'waktu' => 'Panggang 175°C selama 11 menit',
                'langkah' => [
                    'Sangrai sebentar kacang macadamia lalu cincang kasar untuk tekstur renyah.',
                    'Kocok butter dan gula hingga creamy, masukkan telur, lalu campur tepung dan bubuk matcha pilihan.',
                    'Lipat potongan white chocolate dan macadamia ke dalam adonan, bentuk bulat tebal.',
                    'Panggang di suhu 175°C selama 10–12 menit agar warna hijau matcha tetap cerah dan bagian tengah chewy.',
                ],
            ],
        ];

        $byCategory = [
            'Cake' => [
                'ringkas' => 'Adonan kue dipanggang perlahan lalu dilapisi krim dingin sesuai karakter rasa.',
                'waktu' => 'Dibuat segar setiap pagi',
                'langkah' => ['Kocok bahan utama hingga tercampur lembut.', 'Panggang atau susun berlapis sesuai resep dapur.', 'Dinginkan agar tekstur set sebelum disajikan.'],
            ],
            'Pastry' => [
                'ringkas' => 'Adonan bermentega dipanggang hingga mengembang renyah keemasan dengan isian manis.',
                'waktu' => 'Dipanggang hangat setiap pagi',
                'langkah' => ['Siapkan adonan pastry bermentega.', 'Beri isian atau taburan sesuai menu.', 'Panggang hingga kecokelatan dan renyah di luar.'],
            ],
            'Ice Cream' => [
                'ringkas' => 'Bahan segar dicampur perlahan lalu diproses pada suhu dingin hingga lembut padat.',
                'waktu' => 'Disajikan dingin di suhu optimal',
                'langkah' => ['Padukan bahan dasar susu/buah dengan gula.', 'Diamkan adonan dingin agar rasa menyatu.', 'Proses hingga tekstur halus lembut tanpa kristal es.'],
            ],
            'Pudding' => [
                'ringkas' => 'Campuran susu/krim dimasak perlahan dan didinginkan agar lembut saat disendok.',
                'waktu' => 'Set dingin sebelum disajikan',
                'langkah' => ['Masak bahan cair bersama perasa alami dengan api kecil.', 'Saring dan tuang ke wadah saji.', 'Dinginkan hingga set lalu beri saus atau topping segar.'],
            ],
            'Cookies' => [
                'ringkas' => 'Adonan butter dicampur isian pilihan lalu dipanggang hingga harum keemasan.',
                'waktu' => 'Dipanggang harian dalam batch kecil',
                'langkah' => ['Kocok butter dan gula hingga lembut.', 'Campur bahan kering beserta cokelat/kacang.', 'Panggang hingga tepian renyah dan tengah tetap empuk.'],
            ],
        ];

        return $byName[$this->nama_dessert] ?? ($byCategory[$this->kategori] ?? $byCategory['Cake']);
    }
}
