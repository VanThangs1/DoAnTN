@extends('layouts.user-layout')

@section('style')
    <style>
        /* CSS TỔNG QUAN VÀ KHU VỰC CHÍNH */
        .about-page {
            padding: 40px 0;
            background-color: #f8f8f8; /* Nền nhẹ nhàng */
        }

        .container-about {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* STYLE CHO TIÊU ĐỀ CHÍNH (.title-section) */
        .title-section {
            position: relative;
            text-align: center;
            margin-bottom: 50px;
            padding-bottom: 10px;
            color: #1a237e; /* Màu xanh đậm cho tiêu đề */
            font-size: 2.5em;
            font-weight: 700;
            text-transform: uppercase;
        }

        .title-section::after { /* Đường gạch ngang mỏng toàn bộ */
            position: absolute;
            content: '';
            display: block;
            width: 100%;
            height: 1px;
            background: #e0e0e0;
            bottom: 0;
            left: 0;
        }

        .title-section::before { /* Đường gạch nổi bật (đỏ) ở giữa */
            position: absolute;
            z-index: 1;
            content: '';
            width: 80px;
            height: 4px;
            background: #d32f2f; /* Màu đỏ nổi bật */
            bottom: -1px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* KHU VỰC THÔNG TIN */
        .story-section {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
        }
        .story-section h2 {
            color: #388e3c; /* Màu xanh lá cho sub-title */
            margin-bottom: 20px;
            font-size: 1.8em;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        .story-section p {
            line-height: 1.7;
            color: #555;
            font-size: 1.05em;
        }

        /* MISSION & VISION & CORE VALUES (SỨ MỆNH & TẦM NHÌN & GIÁ TRỊ) */
        .core-pillars {
            display: flex;
            gap: 30px;
            margin-bottom: 40px;
        }

        .pillar-item {
            flex: 1;
            padding: 25px;
            background-color: #ffffff;
            border-radius: 8px;
            border-top: 5px solid;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }
        .pillar-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .pillar-item.mission { border-top-color: #1976d2; } /* Xanh dương */
        .pillar-item.vision { border-top-color: #fbc02d; } /* Vàng */
        .pillar-item.values { border-top-color: #d32f2f; } /* Đỏ */

        .pillar-item h3 {
            font-size: 1.3em;
            margin-top: 0;
            margin-bottom: 15px;
            color: #333;
        }

        .pillar-item ul {
            list-style: none;
            padding-left: 0;
        }

        .pillar-item ul li {
            margin-bottom: 10px;
            color: #555;
        }

        /* HỆ THỐNG CỬA HÀNG */
        .store-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 cột */
            gap: 20px;
            margin-top: 20px;
        }

        .store-item {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #eee;
            text-align: center;
        }

        .store-item .footer-title {
            font-size: 1.2em;
            font-weight: 600;
            color: #1a237e;
            margin-bottom: 10px;
        }

        .store-item p {
            margin: 0;
            color: #777;
        }
        
        /* Responsive cơ bản */
        @media (max-width: 900px) {
            .core-pillars, .store-grid {
                flex-direction: column;
                display: flex;
            }
        }
    </style>
@endsection

@section('main')
<div class="about-page">
    <div class="container-about">
        
        <div class="title-section">
            Về ShoeShop - Đồng hành cùng phong cách của bạn
        </div>

        {{-- LỊCH SỬ HÌNH THÀNH --}}
        <div class="story-section">
            <h2><i class="fa-solid fa-shoe-prints"></i> Hành trình của chúng tôi</h2>
            <p>
                <b>ShoeShop</b> được khai sinh vào năm 2020 tại TP. Vinh, xuất phát từ niềm đam mê mãnh liệt dành cho giày dép và mong muốn mang lại những sản phẩm chất lượng, hợp thời trang với mức giá phải chăng cho giới trẻ và người tiêu dùng Việt Nam. 
            </p>
            <p>
                Trải qua hơn 5 năm phát triển, từ một cửa hàng nhỏ, ShoeShop đã tự hào mở rộng thành một chuỗi cửa hàng uy tín, nơi khách hàng không chỉ mua một đôi giày mà còn tìm thấy nguồn cảm hứng cho phong cách sống của mình. Chúng tôi không ngừng tìm kiếm và nhập khẩu các mẫu mã độc đáo, cam kết về chất lượng và dịch vụ hậu mãi tốt nhất.
            </p>
        </div>

        {{-- SỨ MỆNH - TẦM NHÌN - GIÁ TRỊ CỐT LÕI (Sử dụng Flexbox/Grid) --}}
        <div class="core-pillars">
            <div class="pillar-item mission">
                <h3><i class="fa-solid fa-bullseye"></i> Sứ Mệnh</h3>
                <p>
                    Cung cấp những sản phẩm giày dép chất lượng hàng đầu, luôn cập nhật xu hướng toàn cầu, đồng thời xây dựng một cộng đồng mua sắm trực tuyến và trực tiếp dễ dàng, đáng tin cậy.
                </p>
            </div>
            
            <div class="pillar-item vision">
                <h3><i class="fa-solid fa-eye"></i> Tầm Nhìn</h3>
                <p>
                    Trở thành thương hiệu bán lẻ giày dép hàng đầu tại Việt Nam, được khách hàng tin yêu tuyệt đối nhờ sự khác biệt trong chất lượng sản phẩm và trải nghiệm dịch vụ khách hàng 5 sao.
                </p>
            </div>

            <div class="pillar-item values">
                <h3><i class="fa-solid fa-hands-holding-child"></i> Giá Trị Cốt Lõi</h3>
                <ul>
                    <li>**Chất lượng ưu tiên:** Sản phẩm phải bền bỉ và thoải mái.</li>
                    <li>**Khách hàng là trung tâm:** Lắng nghe và phục vụ tận tâm.</li>
                    <li>**Đổi mới liên tục:** Cập nhật mẫu mã và công nghệ.</li>
                </ul>
            </div>
        </div>

        {{-- HỆ THỐNG CỬA HÀNG --}}
        <div class="story-section">
            <h2><i class="fa-solid fa-map-location-dot"></i> Hệ thống cửa hàng</h2>
            <p>
                Ghé thăm một trong ba cơ sở của chúng tôi tại TP. Vinh để trải nghiệm sản phẩm trực tiếp và nhận được sự tư vấn chuyên nghiệp nhất!
            </p>

            <div class="store-grid">
                <div class="store-item">
                    <div class="footer-title">Cơ sở 1 - The First Store</div>
                    <p><i class="fa-solid fa-location-dot"></i> Số 10/06, đường Võ Thị Sáu, Tp-Vinh</p>
                    <p>Giờ làm việc: 8h00 - 22h00</p>
                </div>
                <div class="store-item">
                    <div class="footer-title">Cơ sở 2 - New Era</div>
                    <p><i class="fa-solid fa-location-dot"></i> Số nhà 20, đường Nguyễn Văn Cừ, Tp-Vinh</p>
                    <p>Giờ làm việc: 8h30 - 22h30</p>
                </div>
                <div class="store-item">
                    <div class="footer-title">Cơ sở 3 - Modern Outlet</div>
                    <p><i class="fa-solid fa-location-dot"></i> Số 13, đường Phạm Kinh Vỹ, Tp-Vinh</p>
                    <p>Giờ làm việc: 9h00 - 21h00</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection