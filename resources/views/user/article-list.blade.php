@extends('layouts.user-layout')

@section('style')
<style>
    /* Wrapper cho toàn bộ trang bài viết */
    .blog-listing-wrapper {
        padding: 40px 20px;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Tiêu đề trang */
    .page-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .page-header h3 {
        color: #cc0000; /* Màu đỏ nổi bật cho tiêu đề chính */
        font-size: 32px;
        font-weight: 700;
        text-transform: uppercase;
        position: relative;
        padding-bottom: 15px;
        margin: 0;
    }

    .page-header h3::after {
        content: '';
        display: block;
        width: 60px;
        height: 3px;
        background: #cc0000;
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
    }

    /* Danh sách bài viết */
    .article-list {
        background: #fff;
    }

    /* Thiết kế từng bài viết */
    .article-list .article-item {
        display: flex;
        align-items: center;
        padding: 20px 0;
        border-bottom: 1px solid #eee; /* Dùng border-bottom mỏng để phân cách */
        text-decoration: none;
        color: #333;
        transition: background-color 0.3s ease;
    }

    .article-list .article-item:last-child {
        border-bottom: none;
    }

    .article-list .article-item:hover {
        background-color: #fafafa;
    }

    /* Khung hình ảnh */
    .article-item .item-media {
        flex-shrink: 0;
        width: 250px;
        height: 160px;
        overflow: hidden;
        margin-right: 25px;
        border-radius: 6px;
    }

    .article-item .item-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .article-item:hover .item-media img {
        transform: scale(1.05);
    }

    /* Phần thông tin */
    .article-item .item-content {
        flex-grow: 1;
    }

    .article-item .item-title {
        font-size: 24px;
        font-weight: 600;
        color: #003366; /* Màu tiêu đề đậm */
        margin-bottom: 10px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.3s ease;
    }

    .article-item:hover .item-title {
        color: #ff4d4d; /* Đổi màu khi hover */
    }

    .article-item .item-description {
        font-size: 16px;
        color: #666;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Responsive cho mobile */
    @media (max-width: 768px) {
        .blog-listing-wrapper {
            padding: 20px 10px;
        }
        
        .article-list .article-item {
            flex-direction: column;
            align-items: flex-start;
            padding: 15px 0;
        }

        .article-item .item-media {
            width: 100%;
            height: 180px;
            margin-right: 0;
            margin-bottom: 15px;
        }

        .article-item .item-title {
            font-size: 20px;
        }
    }
</style>
@endsection

@section('main')
<div class="blog-listing-wrapper">
    <div class="page-header">
        <h3>DANH SÁCH BÀI VIẾT</h3>
    </div>
    
    <div class="article-list">
        @foreach($articles as $article)
            <a href="{{ route('article-detail', ['slug' => $article->slug]) }}" class="article-item">
                <div class="item-media">
                    <img src="{{ $article->image }}" alt="{{ $article->title }}">
                </div>
                <div class="item-content">
                    <div class="item-title">{{ $article->title }}</div>
                    <div class="item-description">{{ $article->description }}</div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection