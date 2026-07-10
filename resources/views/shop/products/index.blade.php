@extends('shop.layouts.app')

@section('title', 'جميع المنتجات - الرعاية الطبية')

@section('content')
<div class="row">
    <!-- Sidebar / Filters -->
    <div class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px;">
            <h5 class="fw-bold mb-4">تصفية المنتجات</h5>
            
            <form action="{{ route('shop.products') }}" method="GET">
                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted">البحث</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="ابحث عن منتج..." value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted">الأصناف</label>
                    <div class="list-group list-group-flush">
                        <a href="{{ route('shop.products') }}" class="list-group-item list-group-item-action border-0 px-0 {{ !request('category') ? 'text-primary fw-bold' : '' }}">
                            كل الأصناف
                        </a>
                        @foreach($categories as $category)
                            <a href="{{ route('shop.products', ['category' => $category->slug]) }}" class="list-group-item list-group-item-action border-0 px-0 {{ request('category') == $category->slug ? 'text-primary fw-bold' : '' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">المنتجات المتاحة</h4>
            <span class="text-muted small">عرض {{ $products->count() }} من أصل {{ $products->total() }} منتج</span>
        </div>

        @if($products->count() > 0)
            <div class="row g-4">
                @foreach($products as $product)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 product-card shadow-sm">
                            <img src="{{ $product->main_image ?? 'https://via.placeholder.com/300x250?text=No+Image' }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold text-dark h6">{{ $product->name }}</h5>
                                <p class="card-text text-muted small flex-grow-1">{{ Str::limit($product->description, 50) }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="fw-bold text-primary">{{ number_format($product->price, 2) }} ر.ي</span>
                                    <form action="{{ route('shop.cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-primary btn-sm rounded-pill px-3">
                                            <i class="fas fa-cart-plus me-1"></i> أضف
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-5 card border-0 shadow-sm rounded-4">
                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">لم يتم العثور على منتجات تطابق بحثك</h5>
            </div>
        @endif
    </div>
</div>
@endsection
