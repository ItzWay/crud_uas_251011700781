@php $f = $feature ?? null; @endphp
<div class="row g-3">
  <div class="col-md-8">
    <label class="form-label">Judul</label>
    <input name="judul" value="{{ old('judul', $f?->judul) }}" maxlength="60" class="form-control @error('judul') is-invalid @enderror">
    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-4">
    <label class="form-label">Urutan</label>
    <input type="number" name="urutan" value="{{ old('urutan', $f?->urutan ?? $next ?? 1) }}" class="form-control @error('urutan') is-invalid @enderror">
    @error('urutan')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-12">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" rows="2" maxlength="200" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $f?->deskripsi) }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-12">
    <label class="form-label">Gambar kartu <small class="text-muted">(opsional, kosong = pakai foto dessert)</small></label>
    @if($f?->gambar_url)<div class="mb-2"><img src="{{ $f->gambar_url }}" height="90" class="rounded"></div>@endif
    <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label">Warna panel teks</label>
    <select name="warna" class="form-select @error('warna') is-invalid @enderror">
      @foreach(\App\Models\Feature::WARNA as $k => $l)
        <option value="{{ $k }}" @selected(old('warna', $f?->warna ?? 'mangga') === $k)>{{ $l }}</option>
      @endforeach
    </select>
    @error('warna')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>
<div class="mt-4 d-flex gap-2">
  <button class="btn btn-primary">Simpan</button>
  <a href="{{ route('features.index') }}" class="btn btn-light border">Batal</a>
</div>
