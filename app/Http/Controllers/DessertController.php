<?php
namespace App\Http\Controllers;

use App\Models\Dessert;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DessertController extends Controller
{
    private function rules(bool $isUpdate = false): array
    {
        return [
            'gambar' => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_dessert' => 'required|string|max:100',
            'komposisi' => 'required|string',
            'harga' => 'required|integer|min:0',
            'kategori' => ['required', Rule::in(Dessert::KATEGORI)],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute tidak boleh negatif.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'max' => ':attribute melebihi batas ukuran/panjang.',
            'in' => 'Kategori tidak valid.',
        ];
    }

    public function index()
    {
        return view('desserts.index', ['desserts' => Dessert::orderBy('id_dessert')->get()]);
    }

    public function create()
    {
        return view('desserts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['gambar'] = $request->file('gambar')->store('desserts', 'public');
        Dessert::create($data);
        return redirect()->route('desserts.index')->with('success', 'Data dessert berhasil ditambahkan.');
    }

    public function edit(Dessert $dessert)
    {
        return view('desserts.edit', compact('dessert'));
    }

    public function update(Request $request, Dessert $dessert)
    {
        $data = $request->validate($this->rules(true), $this->messages());
        if ($request->hasFile('gambar')) {
            if ($dessert->gambar) Storage::disk('public')->delete($dessert->gambar);
            $data['gambar'] = $request->file('gambar')->store('desserts', 'public');
        } else {
            unset($data['gambar']);
        }
        $dessert->update($data);
        return redirect()->route('desserts.index')->with('success', 'Data dessert berhasil diperbarui.');
    }

    public function destroy(Dessert $dessert)
    {
        if ($dessert->gambar) Storage::disk('public')->delete($dessert->gambar);
        $dessert->delete();
        return redirect()->route('desserts.index')->with('success', 'Data dessert berhasil dihapus.');
    }

    public function exportPdf()
    {
        $pdf = Pdf::loadView('desserts.pdf', ['desserts' => Dessert::orderBy('id_dessert')->get()])
            ->setPaper('a4', 'landscape');
        return $pdf->download('laporan-data-dessert.pdf');
    }
}
