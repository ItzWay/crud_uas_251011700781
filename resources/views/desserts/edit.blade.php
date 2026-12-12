@extends('layouts.admin')
@section('title','Edit Dessert')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <h5 class="mb-3">Edit Data Dessert #{{ $dessert->id_dessert }}</h5>
  <form method="POST" action="{{ route('desserts.update',$dessert) }}" enctype="multipart/form-data" novalidate>@csrf @method('PUT')
    @include('desserts._form')
  </form>
</div></div>
@endsection
