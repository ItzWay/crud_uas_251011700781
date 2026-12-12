<?php
namespace App\Http\Controllers;

use App\Models\Dessert;
use App\Models\Feature;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDessert = Dessert::count();
        $daftarKategori = Dessert::KATEGORI;
        $jumlahPerKategori = Dessert::selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        $totalKeunggulan = Feature::count();
        $rataRataHarga = (int) round((float) (Dessert::avg('harga') ?? 0));
        $dessertTerbaru = Dessert::latest('id_dessert')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalDessert',
            'daftarKategori',
            'jumlahPerKategori',
            'totalKeunggulan',
            'rataRataHarga',
            'dessertTerbaru'
        ));
    }
}
