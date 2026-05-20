@extends('layouts.master')

@section('content')

<h1 style="margin-bottom:20px;">
    Product List
</h1>

@foreach($products as $product)

<div class="product-card">

    <h2>
        {{ $product['name'] }}
    </h2>

    <p>
        <strong>Brand:</strong>
        {{ $product['brand'] }}
    </p>

    <p>
        <strong>Price:</strong>
        {{ $product['price'] }}
    </p>

    <p>
        <strong>Description:</strong>
        {{ $product['description'] }}
    </p>

</div>

@endforeach

@endsection