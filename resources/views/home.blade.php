@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 mb-4">Welcome to PhoneShop</h1>
            <p class="lead mb-4">Discover the latest smartphones at unbeatable prices</p>
            <a href="{{ route('shop') }}" class="btn btn-light btn-lg">Shop Now</a>
        </div>
    </div>

    <div class="container my-5">
        <!-- Categories -->
        <h2 class="text-center mb-4">Shop by Category</h2>
        <div class="row mb-5">
            @foreach($categories as $category)
                <div class="col-md-2 col-6 mb-3">
                    <div class="text-center">
                        <a href="{{ route('category', $category->slug) }}" class="text-decoration-none">
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="img-fluid rounded-circle mb-2" style="width: 100px; height: 100px; object-fit: cover;">
                            @else
                                <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 100px; height: 100px;">
                                    <i class="fas fa-mobile-alt fa-3x text-white"></i>
                                </div>
                            @endif
                            <h6>{{ $category->name }}</h6>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Featured Products -->
        <h2 class="text-center mb-4">Featured Products</h2>
        <div class="row">
            @foreach($featuredProducts as $product)
                <div class="col-md-3 col-6">
                    <div class="card product-card h-100">
                        @if($product->images && count($product->images) > 0)
                            <img src="{{ asset('storage/' . $product->images[0]) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-mobile-alt fa-4x text-white"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-truncate">{{ Str::limit($product->description, 100) }}</p>
                            <div class="product-price">
                                ${{ number_format($product->final_price, 2) }}
                                @if($product->sale_price)
                                    <span class="old-price">${{ number_format($product->price, 2) }}</span>
                                @endif
                            </div>
                            <button class="btn btn-primary mt-2 add-to-cart" data-product='@json($product)'>
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                            <button class="btn btn-outline-danger mt-2 add-to-wishlist" data-product-id="{{ $product->id }}">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- New Products -->
        <h2 class="text-center mb-4 mt-5">New Arrivals</h2>
        <div class="row">
            @foreach($newProducts as $product)
                <div class="col-md-3 col-6">
                    <div class="card product-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <div class="product-price">
                                ${{ number_format($product->final_price, 2) }}
                            </div>
                            <a href="{{ route('product.details', $product->slug) }}" class="btn btn-outline-primary mt-2">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Brands -->
    <div class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-4">Top Brands</h2>
            <div class="row text-center">
                @foreach($brands as $brand)
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('brand', $brand->slug) }}" class="text-decoration-none">
                            @if($brand->logo)
                                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" style="max-height: 80px;">
                            @else
                                <h4>{{ $brand->name }}</h4>
                            @endif
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.add-to-cart').click(function() {
        let product = $(this).data('product');
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        cart.push(product);
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        alert('Product added to cart!');
    });
});
</script>
@endpush