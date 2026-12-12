@extends('layouts.admin')
@section('title','Edit Keunggulan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <h5 class="mb-3">Edit Keunggulan</h5>
  <form method="POST" action="{{ route('features.update',$feature) }}" enctype="multipart/form-data" novalidate>@csrf @method('PUT')
    @include('features._form')
  </form>
</div></div>
@endsection
