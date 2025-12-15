@extends('layouts.user-layout')

@section('style')
    <style>
        .home {
            min-height: 300px;
            padding-left: 20px;
        }

        .product-list {
            border: 1px solid #ccc;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-gap: 10px;
        }

        .product-list .item {
            text-decoration: none;
            color: #333;
        }

        .product-list .item .info {
            padding: 5px 7px;
        }

        .product-list .item .name {
            display: -webkit-box;
            -webkit-line-clamp: 2; /* Số dòng muốn hiển thị */
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 5px;
            height: 40px;

        }

        .product-list .item .price span:nth-child(1) {
            text-decoration: line-through;
        }

        .product-list .item .price span:nth-child(2) {
            color: red;
            font-weight: 500;
        }

        .product-list .item img {
            width: 100%;
            height:200px;
        }

        .title {
            position: relative;
            margin-bottom: 20px;
            
            padding-bottom: 3px;
            color: blue;
        }

        .title::after {
            position: absolute;
            content: '';
            display: block;
            clear: both;
            width: 100%;
            height: 3px;
            background: #ccc;
            top: 100%;
        }

        .title::before {
            position: absolute;
            z-index: 1;
            content: '';
            display: block;
            clear: both;
            width: 300px;
            height: 3px;
            background: red;
            top: 100%;
        }

    </style>
@endsection

@section('main')
<div class="contact">
            <div>
                <div class="footer-title" style="text-align:center"><b>Địa chỉ liên hệ gồm 3 cửa hàng </b></div>
                <div class="bottom-footer layout-center">
            <div class="container">
            <div>
                <div class="footer-title">Cơ sở 1</div>
                <div class="list">
                    <p><i class="fa-solid fa-angles-right"></i>Đặt tại số 10/06, Võ Thị 6, Tp-Vinh</p>
                    <img src="C:\Users\Admin\Downloads" alt="Mô tả ảnh">
                </div>
            </div>
            <div>
                <div class="footer-title">Cở sở 2</div>
                <div class="list">
                    <p><i class="fa-solid fa-angles-right"></i>Số nhà 20, đường Nguyễn Văn Cừ, Tp-Vinh</p>
                    <img src="C:\Users\Admin\Downloads" alt="Mô tả ảnh">
                </div>
            </div>
            <div>
                <div class="footer-title">Cở sở 3</div>
                <div class="list">
                    <p><i class="fa-solid fa-angles-right"></i>số 13 , đường phạm kinh vỹ, Tp-Vinh</p>
                    <img src="C:\Users\Admin\Downloads" alt="Mô tả ảnh">
                </div>
            </div>
        </div>
    </div>
                </div>
</div>
@endsection