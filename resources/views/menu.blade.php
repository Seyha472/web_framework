@extends('layouts.app')

@section('title', 'Furniture Menu')

@section('content')
    <section class="hero">
        <h1 class="section-title">Our Furniture Collection</h1>
        <p class="section-intro">Explore the furniture pieces that bring comfort, craftsmanship, and a modern style to your home. Every item is selected for quality, design, and everyday living.</p>
    </section>

    <section class="card-grid">
        @foreach($products as $product)
            <article class="card">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                <div class="card-body">
                    <h3>{{ $product['name'] }}</h3>
                    <p>{{ $product['description'] }}</p>
                    <div class="product-meta">
                        <span>{{ $product['price'] }}</span>
                        <span>In stock</span>
                    </div>
                </div>
            </article>
        @endforeach
    </section>
@endsection
