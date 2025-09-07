@extends('layouts.adminkit')
@section('title','تعديل منتج')
@section('content')
<div class="container-fluid p-0">
  <h1 class="h3 mb-3">تعديل: {{ $product->name }}</h1>
  @include('products._form', [
    'action' => route('products.update', $product),
    'method' => 'PUT',
    'product' => $product,
    'buttonText' => 'تحديث'
  ])
</div>
@endsection
