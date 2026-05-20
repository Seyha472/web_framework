<?php

namespace App\Http\Controllers;

class FurnitureController extends Controller
{
    public function home()
    {
        return view('welcome');
    }

    public function about()
    {
        return view('about');
    }

    public function menu()
    {
        $products = [
            [
                'name' => 'Oak Dining Table',
                'price' => '$429',
                'description' => 'A solid oak table seating up to six guests.',
                'image' => 'https://images.unsplash.com/photo-1472220625704-91e1462799b2?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Modern Sofa',
                'price' => '$899',
                'description' => 'Soft fabric sofa with clean lines and cozy cushions.',
                'image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Scandinavian Lounge Chair',
                'price' => '$299',
                'description' => 'A sleek lounge chair with warm wood and soft upholstery.',
                'image' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Glass Top Coffee Table',
                'price' => '$219',
                'description' => 'Minimal glass table with an elegant metal frame.',
                'image' => 'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Leather Accent Chair',
                'price' => '$349',
                'description' => 'Soft leather chair for a stylish reading corner.',
                'image' => 'https://images.unsplash.com/photo-1549187774-b4e9b0445b41?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Wooden Console Table',
                'price' => '$189',
                'description' => 'A narrow console table perfect for hallway styling.',
                'image' => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Rustic Bookshelf',
                'price' => '$259',
                'description' => 'A rustic shelf unit that brings warmth to every room.',
                'image' => 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name' => 'Patio Dining Set',
                'price' => '$749',
                'description' => 'Outdoor dining set built for alfresco dinners.',
                'image' => 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?auto=format&fit=crop&w=800&q=80',
            ],
        ];

        return view('menu', compact('products'));
    }

    public function contact()
    {
        return view('contact');
    }
}
