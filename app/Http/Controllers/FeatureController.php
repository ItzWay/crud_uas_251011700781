<?php
namespace App\Http\Controllers;

use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FeatureController extends Controller
{
    private function rules(): array
    {
        return [
            'judul' => 'required|string|max:60',
            'deskripsi' => 'required|string|max:200',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'warna' => ['required', Rule::in(array_keys(Feature::WARNA))],
            'urutan' => 'required|integer|min:1|max:99',
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal :min.',
            'in' => ':attribute tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat jpg, jpeg, png, atau webp.',
        ];
    }

    public function index()
    {
        return view('features.index', ['features' => Feature::orderBy('urutan')->get()]);
    }

    public function create()
    {
        return view('features.create', ['next' => (Feature::max('urutan') ?? 0) + 1]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        if ($request->hasFile('gambar')) $data['gambar'] = $request->file('gambar')->store('features', 'public');
        Feature::create($data);
        return redirect()->route('features.index')->with('success', 'Keunggulan berhasil ditambahkan.');
    }

    public function edit(Feature $feature)
    {
        return view('features.edit', compact('feature'));
    }

    public function update(Request $request, Feature $feature)
    {
        $data = $request->validate($this->rules(), $this->messages());
        if ($request->hasFile('gambar')) {
            if ($feature->gambar) Storage::disk('public')->delete($feature->gambar);
            $data['gambar'] = $request->file('gambar')->store('features', 'public');
        } else {
            unset($data['gambar']);
        }
        $feature->update($data);
        return redirect()->route('features.index')->with('success', 'Keunggulan berhasil diperbarui.');
    }

    public function destroy(Feature $feature)
    {
        if ($feature->gambar) Storage::disk('public')->delete($feature->gambar);
        $feature->delete();
        return redirect()->route('features.index')->with('success', 'Keunggulan berhasil dihapus.');
    }
}
