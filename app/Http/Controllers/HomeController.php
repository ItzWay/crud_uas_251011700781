<?php
namespace App\Http\Controllers;

use App\Models\Dessert;
use App\Models\Feature;

class HomeController extends Controller
{
    public function index()
    {
        return view('public.home', [
            'desserts' => Dessert::latest('id_dessert')->get(),
            'features' => Feature::orderBy('urutan')->get(),
        ]);
    }

    public function show(Dessert $dessert)
    {
        $others = Dessert::whereKeyNot($dessert->getKey())
            ->orderByRaw('kategori = ? desc', [$dessert->kategori])
            ->latest('id_dessert')
            ->take(4)
            ->get();

        return view('public.show', compact('dessert', 'others'));
    }
}
