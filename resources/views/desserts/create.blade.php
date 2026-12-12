@extends('layouts.admin')
@section('title','Tambah Dessert')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <h5 class="mb-3">Tambah Data Dessert</h5>
  <form method="POST" action="{{ route('desserts.store') }}" enctype="multipart/form-data" novalidate>@csrf
    @include('desserts._form')
  </form>
</div></div>
@endsection
