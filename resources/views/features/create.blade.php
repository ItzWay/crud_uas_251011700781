@extends('layouts.admin')
@section('title','Tambah Keunggulan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <h5 class="mb-3">Tambah Keunggulan</h5>
  <form method="POST" action="{{ route('features.store') }}" enctype="multipart/form-data" novalidate>@csrf
    @include('features._form')
  </form>
</div></div>
@endsection
