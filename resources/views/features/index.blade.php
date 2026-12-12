@extends('layouts.admin')
@section('title','Keunggulan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <div class="d-flex justify-content-between mb-3">
    <div><h5 class="mb-0">Keunggulan (section di halaman depan)</h5><small class="text-muted">Tampil berurutan sesuai kolom Urutan.</small></div>
    <a href="{{ route('features.create') }}" class="btn btn-primary btn-sm align-self-start"><i class="bi bi-plus-lg"></i> Tambah</a>
  </div>
  <div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead><tr><th>Urutan</th><th>Gambar</th><th>Judul</th><th>Deskripsi</th><th>Warna</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($features as $f)
      <tr>
        <td>{{ $f->urutan }}</td>
        <td>@if($f->gambar_url)<img src="{{ $f->gambar_url }}" width="56" height="56" class="rounded object-fit-cover">@else<span class="text-muted">-</span>@endif</td>
        <td>{{ $f->judul }}</td>
        <td>{{ $f->deskripsi }}</td>
        <td><span class="badge text-bg-light border">{{ \App\Models\Feature::WARNA[$f->warna] ?? $f->warna }}</span></td>
        <td class="text-nowrap">
          <a href="{{ route('features.edit',$f) }}" class="btn btn-success btn-sm">Edit</a>
          <form action="{{ route('features.destroy',$f) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus keunggulan ini?')">@csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted">Belum ada data. Section Keunggulan disembunyikan di halaman depan.</td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
</div></div>
@endsection
