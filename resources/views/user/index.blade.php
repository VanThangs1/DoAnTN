@extends('layouts.user-layout')

@section('style')
<style>
    /* 1. Thiết lập chung cho trang danh sách */
    .product-listing-page {
        padding: 40px 20px;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* 2. Tiêu đề trang */
    .page-title-section {
        text-align: center;
        margin-bottom: 40px;
    }

    .page-title-section h3 {
        font-size: 32px;
        font-weight: 700;
        color: #003366; /* Màu xanh thương hiệu */
        text-transform: uppercase;
        position: relative;
        padding-bottom: 10px;
        margin: 0;
    }

    .page-title-section h3::after {
        content: '';
        display: block;
        width: 60px;
        height: 3px;
        background: #ff4d4d; /* Màu đỏ làm điểm nhấn */
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        border-radius: 2px;
    }

    /* 3. Grid sản phẩm Responsive */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    /* 4. Thiết kế Product Card */
    .product-card {
        text-decoration: none;
        color: #333;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    /* Vỏ bọc hình ảnh */
    .product-card .img-wrapper {
        height: 250px; /* Chiều cao cố định cho ảnh */
        overflow: hidden;
        position: relative;
    }

    .product-card .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .img-wrapper img {
        transform: scale(1.05); /* Hiệu ứng zoom ảnh khi hover */
    }

    /* Thông tin sản phẩm */
    .product-card .info {
        padding: 15px;
        text-align: center;
    }

    .product-card .name {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        line-height: 1.4;
        height: 44px; /* Đảm bảo chiều cao cố định cho 2 dòng */
        margin-bottom: 10px;
        /* Giữ lại tính năng cắt chữ */
        display: -webkit-box;
        -webkit-line-clamp: 2; 
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Giá cả */
    .product-card .price-group {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
    }

    .product-card .original-price {
        text-decoration: line-through;
        color: #999;
        font-weight: 400;
        font-size: 0.9em;
    }

    .product-card .sale-price {
        color: #cc0000; /* Màu đỏ nổi bật cho giá khuyến mãi */
        font-weight: 700;
        font-size: 1.2em;
    }
    
    /* Badge giảm giá (tùy chọn) */
    .discount-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background-color: #ff4d4d;
        color: #fff;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 700;
        z-index: 10;
    }

    /* 5. Pagination (Cần style thêm cho partials.user.pagination) */
    .product-listing-page .pagination {
        text-align: center;
        margin-top: 30px;
    }
    
    /* Responsive cho mobile/tablet */
    @media (max-width: 768px) {
        .product-grid {
            grid-template-columns: repeat(auto-fit, minmax(45%, 1fr)); /* 2 cột trên tablet/mobile ngang */
        }
    }
    @media (max-width: 576px) {
        .product-grid {
            grid-template-columns: 1fr; /* 1 cột trên mobile dọc */
        }
    }
</style>
@endsection

@php 
    $pagination = $products;
@endphp

@section('main')
<div class="product-listing-page">
    <div class="page-title-section">
        <h3>DANH SÁCH SẢN PHẨM</h3>
    </div>
    
    <div class="product-grid">
        @foreach($products as $product)
            <a href="{{ route('product_detail', ['slug' => $product->slug]) }}" class="product-card">
                
                @if(!empty($product->discount) && $product->discount > 0)
                    <div class="discount-badge">-{{ $product->discount }}%</div>
                @endif
                
                <div class="img-wrapper">
                    <img src="{{$product->image}}" alt="{{$product->title}}">
                </div>
                
                <div class="info">
                    <p class="name">{{$product->title}}</p>
                    
                    <div class="price-group">
                        @if(!empty($product->discount) && $product->discount > 0)
                            <span class="original-price">{{ number_format($product->price) }}đ</span>
                            
                            <span class="sale-price">
                                {{ number_format($product->price - ($product->price * $product->discount / 100)) > 0 
                                    ? number_format($product->price - ($product->price * $product->discount / 100)).'đ' 
                                    : 'Miễn phí' 
                                }}
                            </span>
                        @else 
                            <span class="original-price" style="visibility: hidden;">&nbsp;</span> 
                            <span class="sale-price">
                                {{ number_format($product->price) > 0 
                                    ? number_format($product->price).'đ' 
                                    : 'Miễn phí'
                                }}
                            </span>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
    </div>
    
    @if($products->lastpage() > 1)
        <div class="pagination">
            @include('partials.user.pagination')
        </div>
    @endif
</div>
@endsection