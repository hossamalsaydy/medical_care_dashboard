@extends('shop.layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="p-5 mb-4 bg-primary text-white rounded-3 shadow">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">صحتك هي أولويتنا</h1>
            <p class="col-md-8 fs-4">نقدم لك أفضل الحلول والمعدات الطبية من أرقى العلامات التجارية العالمية لتنعم بحياة صحية وآمنة.</p>
            <a href="{{ route('shop.products') }}" class="btn btn-light btn-lg px-5 rounded-pill fw-bold text-primary">تسوق الآن</a>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="mb-5">
        <h3 class="fw-bold mb-4">تصفح حسب الأصناف</h3>
        <div class="row g-4">
            @foreach($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('shop.products', ['category' => $category->slug]) }}" class="text-decoration-none">
                        <div class="card h-100 text-center p-3 border-0 shadow-sm rounded-4 transition-all hover-shadow">
                            <div class="fs-1 text-primary mb-2">
                                <i class="fas fa-folder-open"></i>
                            </div>
                            <h6 class="mb-0 text-dark">{{ $category->name }}</h6>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Featured Products -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">منتجات مميزة</h3>
            <a href="{{ route('shop.products') }}" class="text-primary text-decoration-none">عرض الكل <i class="fas fa-chevron-left ms-1"></i></a>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts as $product)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 product-card shadow-sm">
                        <img src="{{ $product->main_image ?? 'https://via.placeholder.com/300x250?text=No+Image' }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-dark">{{ $product->name }}</h5>
                            <p class="card-text text-muted small flex-grow-1">{{ Str::limit($product->description, 60) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="fs-5 fw-bold text-primary">{{ number_format($product->price, 2) }} ر.ي</span>
                                <form action="{{ route('shop.cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-outline-primary btn-sm rounded-circle">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
