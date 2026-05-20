@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <section class="hero">
        <h1 class="section-title">Welcome to Your Furniture Shop</h1>
        <p class="section-intro">Discover beautiful furniture for every room. Fresh styles, warm finishes, and furniture that feels like home.</p>
        <div class="button-group">
            <a href="{{ route('menu') }}">Browse Furniture</a>
            <a href="{{ route('about') }}" class="secondary">Learn More</a>
        </div>
    </section>

    <section class="card-grid">
        <article class="card">
            <img src="https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=800&q=80" alt="Elegant sofa">
            <div class="card-body">
                <h3>Living Room Comfort</h3>
                <p>Soft seating and lounge pieces designed for relaxation, entertaining, and everyday comfort.</p>
            </div>
        </article>
        <article class="card">
            <img src="https://images.unsplash.com/photo-1549187774-b4e9b0445b41?auto=format&fit=crop&w=800&q=80" alt="Dining table">
            <div class="card-body">
                <h3>Dining Room Style</h3>
                <p>Dining tables, chairs, and accent furnishings that create a warm and inviting dining experience.</p>
            </div>
        </article>
        <article class="card">
            <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=800&q=80" alt="Bedroom set">
            <div class="card-body">
                <h3>Bedroom Retreat</h3>
                <p>Comfortable beds and bedroom sets that turn your sleep space into a stylish retreat.</p>
            </div>
        </article>
    </section>
@endsection
