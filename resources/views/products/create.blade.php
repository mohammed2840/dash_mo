@extends('layouts.adminkit')
@section('title','إضافة منتج')
@section('content')
<div class="container-fluid p-0">
  <h1 class="h3 mb-3">إضافة منتج</h1>
  @include('products._form', [
    'action' => route('products.store'),
    'buttonText' => 'حفظ'
  ])
</div>
@endsection
