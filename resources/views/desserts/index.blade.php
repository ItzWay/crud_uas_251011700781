@extends('layouts.admin')
@section('title','Data Dessert')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <h5 class="mb-0">Data Menu Dessert</h5>
    <div class="d-flex gap-2">
      <a href="{{ route('desserts.pdf') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
      <a href="{{ route('desserts.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Data</a>
    </div>
  </div>
  <div class="table-responsive">
  <table id="tbl" class="table table-hover align-middle w-100">
    <thead><tr><th>No</th><th>ID</th><th>Gambar</th><th>Nama Dessert</th><th>Komposisi</th><th>Harga</th><th>Kategori</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($desserts as $d)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->id_dessert }}</td>
        <td>@if($d->gambar_url)<img src="{{ $d->gambar_url }}" width="56" height="56" class="rounded object-fit-cover">@else<span class="text-muted">-</span>@endif</td>
        <td>{{ $d->nama_dessert }}</td>
        <td>{{ $d->komposisi }}</td>
        <td>Rp {{ number_format($d->harga,0,',','.') }}</td>
        <td><span class="badge text-bg-light border">{{ $d->kategori }}</span></td>
        <td class="text-nowrap">
          <a href="{{ route('desserts.edit',$d) }}" class="btn btn-success btn-sm">Edit</a>
          <form action="{{ route('desserts.destroy',$d) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus {{ addslashes($d->nama_dessert) }}?')">@csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  </div>
</div></div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>$('#tbl').DataTable({columnDefs:[{orderable:false,targets:[2,7]}]});</script>
@endpush
