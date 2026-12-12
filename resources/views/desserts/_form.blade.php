@php $d = $dessert ?? null; @endphp
<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nama Dessert</label>
    <input name="nama_dessert" value="{{ old('nama_dessert', $d?->nama_dessert) }}" class="form-control @error('nama_dessert') is-invalid @enderror">
    @error('nama_dessert')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Harga (Rp)</label>
    <input type="number" name="harga" value="{{ old('harga', $d?->harga) }}" class="form-control @error('harga') is-invalid @enderror">
    @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Kategori</label>
    <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
      <option value="">Pilih kategori</option>
      @foreach(\App\Models\Dessert::KATEGORI as $k)
        <option value="{{ $k }}" @selected(old('kategori', $d?->kategori) === $k)>{{ $k }}</option>
      @endforeach
    </select>
    @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-12">
    <label class="form-label">Komposisi</label>
    <textarea name="komposisi" rows="3" class="form-control @error('komposisi') is-invalid @enderror">{{ old('komposisi', $d?->komposisi) }}</textarea>
    @error('komposisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-12">
    <label class="form-label">Gambar @if($d)<small class="text-muted">(kosongkan jika tidak diganti)</small>@endif</label>
    @if($d?->gambar_url)<div class="mb-2"><img src="{{ $d->gambar_url }}" height="90" class="rounded"></div>@endif
    <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>
<div class="mt-4 d-flex gap-2">
  <button class="btn btn-primary">Simpan</button>
  <a href="{{ route('desserts.index') }}" class="btn btn-light border">Batal</a>
</div>
