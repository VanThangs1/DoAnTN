@extends('layouts.user-layout')

@section('style')
    <style>
        .contact-page-wrapper {
            padding: 50px 0;
            background-color: #f8f9fa;
            font-family: sans-serif;
            min-height: 500px;
        }

        .contact-page-wrapper .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .contact-page-wrapper .section-header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .contact-page-wrapper .section-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: #003366;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: inline-block;
            padding-bottom: 10px;
            position: relative;
        }

        .contact-page-wrapper .section-header h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: #ff4d4d;
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
        }

        .contact-page-wrapper .section-header p {
            color: #666;
            margin: 0;
        }

        .contact-page-wrapper .store-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .contact-page-wrapper .store-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            text-decoration: none;
        }

        .contact-page-wrapper .store-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .contact-page-wrapper .store-card .store-image {
            width: 100%;
            height: 220px;
            overflow: hidden;
        }

        .contact-page-wrapper .store-card .store-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
            display: block;
        }

        .contact-page-wrapper .store-card:hover .store-image img {
            transform: scale(1.1);
        }

        .contact-page-wrapper .store-card .store-info {
            padding: 20px;
            text-align: center;
            flex-grow: 1;
        }

        .contact-page-wrapper .store-card .store-name {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .contact-page-wrapper .store-card .store-address {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
            display: flex;
            align-items: start;
            justify-content: center;
            gap: 8px;
        }

        .contact-page-wrapper .store-card .store-address i {
            color: #ff4d4d;
            margin-top: 3px;
        }

        @media (max-width: 768px) {
            .contact-page-wrapper .store-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('main')
<div class="contact-page-wrapper">
    <div class="contact-container">
        
        <div class="section-header">
            <h2>Hệ Thống Cửa Hàng</h2>
            <p>Ghé thăm các chi nhánh của chúng tôi để trải nghiệm sản phẩm tốt nhất</p>
        </div>

        <div class="store-grid">
            
            <div class="store-card">
                <div class="store-image">
                    <img src="{{asset('assets/images/users/chgiay1.jpg')}}" alt="Cửa hàng giày cơ sở 1">
                </div>
                <div class="store-info">
                    <div class="store-name">Cơ sở 1 - Võ Thị Sáu</div>
                    <div class="store-address">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Số 10/06, Đường Võ Thị Sáu, Tp. Vinh, Nghệ An</span>
                    </div>
                </div>
            </div>

            <div class="store-card">
                <div class="store-image">
                    <img src="{{asset('assets/images/users/chgiay2.jpg')}}" alt="Cửa hàng giày cơ sở 2">
                </div>
                <div class="store-info">
                    <div class="store-name">Cơ sở 2 - Nguyễn Văn Cừ</div>
                    <div class="store-address">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Số 20, Đường Nguyễn Văn Cừ, Tp. Vinh, Nghệ An</span>
                    </div>
                </div>
            </div>

            <div class="store-card">
                <div class="store-image">
                    <img src="{{asset('assets/images/users/chgiay3.jpg')}}" alt="Cửa hàng giày cơ sở 3">
                </div>
                <div class="store-info">
                    <div class="store-name">Cơ sở 3 - Phạm Kinh Vỹ</div>
                    <div class="store-address">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Số 13, Đường Phạm Kinh Vỹ, Tp. Vinh, Nghệ An</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection