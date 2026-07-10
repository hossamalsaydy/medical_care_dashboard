@extends('shop.layouts.app')

@section('title', 'سلة التسوق - الرعاية الطبية')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-shopping-cart me-2 text-primary"></i> سلة التسوق</h2>
    
    @if(count($cart) > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 py-3">المنتج</th>
                                    <th class="py-3">السعر</th>
                                    <th class="py-3">الكمية</th>
                                    <th class="py-3">الإجمالي</th>
                                    <th class="py-3 text-center">إجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart as $id => $details)
                                    <tr data-id="{{ $id }}">
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $details['image'] ?? 'https://via.placeholder.com/50' }}" alt="{{ $details['name'] }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                <span class="fw-bold">{{ $details['name'] }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3">{{ number_format($details['price'], 2) }} ر.ي</td>
                                        <td class="py-3" style="width: 120px;">
                                            <input type="number" value="{{ $details['quantity'] }}" class="form-control form-control-sm update-cart" min="1">
                                        </td>
                                        <td class="py-3 fw-bold text-primary">{{ number_format($details['price'] * $details['quantity'], 2) }} ر.ي</td>
                                        <td class="py-3 text-center">
                                            <button class="btn btn-outline-danger btn-sm remove-from-cart">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-4">ملخص الطلب</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>المجموع الفرعي</span>
                        <span>{{ number_format($total, 2) }} ر.ي</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span>الشحن</span>
                        <span class="text-success">مجاني</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">الإجمالي</span>
                        <span class="fw-bold fs-5 text-primary">{{ number_format($total, 2) }} ر.ي</span>
                    </div>
                    <button class="btn btn-primary w-100 py-3 rounded-pill fw-bold">إتمام عملية الشراء</button>
                    <a href="{{ route('shop.products') }}" class="btn btn-outline-secondary w-100 mt-2 py-3 rounded-pill fw-bold">مواصلة التسوق</a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-shopping-basket fa-5x text-muted mb-4"></i>
            <h3 class="text-muted">سلة التسوق فارغة حالياً</h3>
            <p class="mb-4">ابدأ بإضافة بعض المنتجات الرائعة إلى سلتك!</p>
            <a href="{{ route('shop.products') }}" class="btn btn-primary btn-lg px-5 rounded-pill">تصفح المنتجات</a>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    $(".update-cart").change(function (e) {
        e.preventDefault();
        var ele = $(this);
        $.ajax({
            url: '{{ route("shop.cart.update") }}',
            method: "patch",
            data: {
                _token: '{{ csrf_token() }}', 
                id: ele.parents("tr").attr("data-id"), 
                quantity: ele.val()
            },
            success: function (response) {
               window.location.reload();
            }
        });
    });

    $(".remove-from-cart").click(function (e) {
        e.preventDefault();
        var ele = $(this);
        if(confirm("هل أنت متأكد من حذف هذا المنتج؟")) {
            $.ajax({
                url: '{{ route("shop.cart.remove") }}',
                method: "DELETE",
                data: {
                    _token: '{{ csrf_token() }}', 
                    id: ele.parents("tr").attr("data-id")
                },
                success: function (response) {
                    window.location.reload();
                }
            });
        }
    });
</script>
@endsection
