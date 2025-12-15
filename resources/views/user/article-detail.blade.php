@extends('layouts.user-layout')

@section('style')
<style>
    /* Thiết lập tổng thể trang chi tiết */
    .article-detail-page {
        padding: 50px 0;
        background-color: #fcfcfc;
        font-family: 'Georgia', serif; /* Font chữ dễ đọc cho bài viết dài */
    }

    /* Khung giới hạn nội dung để dễ đọc */
    .post-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
        padding: 40px;
    }

    /* Phần Header (Tiêu đề và Mô tả) */
    .post-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }

    .post-header h2 {
        font-size: 38px;
        font-weight: 700;
        color: #1a1a1a;
        line-height: 1.2;
        margin-bottom: 15px;
    }

    .post-header .post-description {
        font-size: 1.15rem;
        color: #666;
        margin: 0;
        line-height: 1.6;
    }

    /* Phần nội dung chính (từ editor) */
    .post-content {
        color: #333;
        font-size: 1.1rem;
        line-height: 1.75;
    }

    /* Định kiểu cho các thẻ HTML bên trong nội dung */
    .post-content p {
        margin-bottom: 1.5em;
    }

    .post-content img {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 30px auto;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .post-content h3 {
        font-size: 26px;
        font-weight: 600;
        color: #333;
        margin-top: 35px;
        margin-bottom: 15px;
        border-left: 4px solid #cc0000; /* Accent color */
        padding-left: 10px;
    }

    .post-content ul,
    .post-content ol {
        margin: 20px 0;
        padding-left: 25px;
    }

    .post-content li {
        margin-bottom: 8px;
    }

    .post-content blockquote {
        margin: 30px 0;
        padding: 20px;
        background: #f8f8f8;
        border-left: 5px solid #003366; /* Accent color */
        font-style: italic;
        color: #555;
    }
</style>
@endsection

@section('main')
<div class="article-detail-page">
    <div class="post-container">
        
        <div class="post-header">
            <h2>{{ $foundArticle->title }}</h2>
            <p class="post-description"><i><b>{{ $foundArticle->description }}</b></i></p>
        </div>

        <div class="post-content">
            {!! $foundArticle->content !!}
        </div>
        
    </div>
</div>
@endsection