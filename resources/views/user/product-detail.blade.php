@extends('layouts.user-layout')

@php
    // --- KHỐI LOGIC PHP KHỞI TẠO DỮ LIỆU ---
    $size_list = ["39", "39-40", "40", "40-41", "41", "40-42", "42", "42-43", "43", "43-44", "44", "44-45", "45", "45-46", "46", "47", "48", "49"];
    $color_list = ["Trắng","Xanh", "Đỏ", "Vàng", "Tím"];

    use Illuminate\Support\Facades\DB;
    use App\Models\Review;

    if(auth() -> guard('web') -> check()) {
        $isFavourite = DB::table('favourites')
            -> where('user_id', auth() -> guard('web') -> user() -> id)
            -> where('product_id', $foundProduct -> id) -> get();
    } else {
        $isFavourite = [];
    }

    $star_avg = $star_avg ?? 0;
    $reviews = $reviews ?? [];
    $reviewself = $reviewself ?? null;
    
    $hasSuccessSession = session('success') ? true : false;
@endphp

@section('style')
    <style>
        /* 1. Thiết lập Biến và Font cơ bản */
        :root {
            --primary-color: #333;
            --accent-color: #007bff;
            --sale-color: #dc3545;
            --star-color: #ffc107;
            --border-color: #e9ecef;
            --background-light: #f8f9fa;
            --transition-speed: 0.3s;
            --radius: 8px;
        }

        .product-detail {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: var(--radius);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            font-size: 1.6rem;
            line-height: 1.6;
        }

        /* 2. Phần trên: Thông tin cơ bản và Mua hàng */
        .product-detail .top {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 40px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .product-detail .top .left .img {
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            overflow: hidden;
            padding: 10px;
            background: var(--background-light);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .product-detail .top .left .img img {
            width: 100%;
            max-height: 500px;
            object-fit: contain;
            border: none;
            padding: 0;
            border-radius: calc(var(--radius) - 2px);
        }

        .product-detail .top .right {
            position: relative;
            padding: 20px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
        }

        .product-detail .top .right .name h3 {
            font-size: 2.8rem;
            margin-bottom: 15px;
            color: var(--primary-color);
            line-height: 1.3;
        }

        .product-detail .top .right .select {
            margin-top: 20px;
        }

        .product-detail .top .right .select > p {
            font-size: 1.7rem;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }
        
        /* Style cho phần trăm khuyến mãi */
        .product-detail .top .right .select .discount-badge {
            font-size: 1.4rem;
            font-weight: 700;
            background-color: var(--sale-color);
            color: #fff;
            padding: 4px 8px;
            border-radius: 4px;
            margin-left: 10px;
            display: inline-flex; 
            align-items: center;
        }

        .product-detail .top .right .select select {
            width: 100%;
            height: 45px;
            padding: 0 15px;
            border: 1px solid #ccc;
            font-size: 1.6rem;
            border-radius: 5px;
            margin-top: 10px;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23333'%3e%3cpath d='M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 1.5em;
            cursor: pointer;
            transition: border-color var(--transition-speed);
        }
        
        .product-detail .top .right .select select:focus {
            border-color: var(--accent-color);
            outline: 1px solid var(--accent-color);
        }

        .product-detail .top .right .select .price {
            margin-top: 20px;
            font-size: 2rem;
            display: flex;
            flex-direction: column;
        }

        .product-detail .top .right .select .price span:nth-child(1) {
            text-decoration: line-through;
            color: #6c757d;
            font-size: 1.6rem;
            margin-bottom: 5px;
        }

        .product-detail .top .right .select .price span:nth-child(2) {
            font-weight: 700;
            color: var(--sale-color);
            font-size: 2.4rem;
        }

        .product-detail .top .right button {
            margin-top: 30px;
            width: 100%;
            padding: 12px 20px;
            font-size: 1.8rem;
            border: none;
            background-color: var(--primary-color);
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color var(--transition-speed);
            font-weight: 600;
        }

        .product-detail .top .right button:hover{
            background-color: #555;
        }

        .product-detail .top .right button i {
            margin-right: 10px;
        }

        .favourite_btn {
            position: absolute;
            z-index: 2;
            right: 15px;
            top: 15px;
            cursor: pointer;
            font-size: 24px;
            color: var(--border-color);
            transition: color var(--transition-speed);
            text-decoration: none;
        }

        .favourite_btn:hover {
            color: #ff4757;
        }

        .favourite_btn .active {
            color: #ff4757;
        }

        /* 3. Phần dưới: Tabs và Nội dung */
        .product-detail .bottom {
            margin-top: 30px;
        }

        .product-detail .bottom .control {
            display: flex;
            border-bottom: 2px solid var(--border-color);
            margin-bottom: 20px;
        }

        .product-detail .bottom .control p {
            margin: 0;
            padding: 0;
        }

        .product-detail .bottom .control p a {
            display: block;
            padding: 10px 20px;
            color: #6c757d;
            font-weight: 500;
            text-decoration: none;
            border-bottom: 3px solid transparent;
            margin-right: 0;
            transition: color var(--transition-speed), border-bottom-color var(--transition-speed);
        }

        .product-detail .bottom .control p a:hover {
            color: var(--accent-color);
        }

        .product-detail .bottom .control .active a {
            color: var(--primary-color);
            border-bottom-color: var(--accent-color);
            font-weight: 600;
            cursor: default;
        }
        
        /* Keyframe cho animation khi tab thay đổi */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .product-detail .bottom .content {
            padding: 10px 0;
            display: none;
        }

        .product-detail .bottom .active-page {
            display: block;
            animation: fadeIn 0.4s ease-out; 
        }

        .product-detail .bottom .content h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .product-detail .bottom .content ol {
            margin-left: 20px;
            padding: 10px 0;
        }
        .product-detail .bottom .content ol li {
            margin-bottom: 8px;
        }

        /* 4. Đánh giá */
        .statist {
            border: 1px solid var(--border-color);
            padding: 15px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-radius: var(--radius);
            background: var(--background-light);
        }

        .statist .common {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding-right: 20px; 
            border-right: 1px solid var(--border-color);
            width: 50%;
            flex-shrink: 0;
        }
        
        .statist .common .star {
            font-size: 30px;
            margin-bottom: 5px;
        }

        .statist .common p {
            font-size: 1.4rem;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .statist .common .star i {
            color: #ccc;
        }
        
        .statist .common .star .active {
            color: var(--star-color);
        }
        
        .reviewself {
            padding-left: 20px;
            width: 50%;
        }

        .reviewself h3 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        
        .reviewself .star {
            font-size: 20px;
            margin-bottom: 10px;
        }
        
        .reviewself .star i {
            cursor: pointer;
            color: #ccc;
            transition: color 0.1s;
        }
        .reviewself .star .active {
            color: var(--star-color);
        }

        .reviewself input[type="text"],
        .reviewself textarea {
            width: 100%;
            padding: 10px;
            font-size: 1.6rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
            resize: vertical;
            transition: border-color var(--transition-speed);
        }
        
        .reviewself button {
            height: 35px;
            width: 150px;
            font-size: 1.6rem;
            background-color: var(--accent-color);
            color: #fff;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background-color var(--transition-speed);
            font-weight: 500;
        }
        
        .reviewself button:hover {
            background-color: #0056b3;
        }


        .user-review {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 15px;
        }

        .user-review:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .user-review .left {
            width: 70px;
            flex-shrink: 0;
        }

        .user-review img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 2px solid var(--border-color);
            object-fit: cover;
        }

        .user-review .right {
            flex: 1;
            margin-left: 15px;
        }

        .user-review .right p b {
            font-size: 1.7rem;
            margin-right: 5px;
        }

        .user-review .right p i {
            font-size: 1.3rem;
            color: #6c757d;
        }

        .user-review .right .star {
            padding: 5px 0;
        }

        .user-review .right .star i {
            font-size: 16px;
            color: #ccc;
        }

        .user-review .right .star .active {
            color: var(--star-color);
        }

        .user-review .right .des p:first-child {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 1.6rem;
        }

        .user-review .right .des p:last-child {
            font-size: 1.5rem;
            color: #555;
        }
        
        /* 6. Modal "Thành công" - ĐÃ SỬA LỖI CSS HIỂN THỊ */
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-20px) translateX(-50%); }
            to { opacity: 1; transform: translateY(0) translateX(-50%); }
        }

        @keyframes modalFadeOut {
            from { opacity: 1; transform: translateY(0) translateX(-50%); }
            to { opacity: 0; transform: translateY(-20px) translateX(-50%); }
        }

        .success_add {
            position: fixed;
            top: 100px;
            left: 50%;
            transform: translate(-50%, 0); /* Sử dụng translate X để căn giữa */
            
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            border-radius: var(--radius);
            width: 400px;
            padding: 20px 30px;
            color: #155724;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            flex-direction: column; /* Giữ nguyên flex-direction cho nội dung */
            align-items: center;
            
            /* Trạng thái ẩn ban đầu */
            display: none; 
            opacity: 0;
            pointer-events: none;
        }

        /* Class hiển thị modal */
        .success_add.show {
            display: flex; /* Bắt đầu hiển thị */
            opacity: 1;
            pointer-events: auto;
            animation: modalFadeIn 0.5s forwards;
        }

        /* Class ẩn modal */
        .success_add.hide {
            animation: modalFadeOut 0.5s forwards;
            pointer-events: none;
        }
        
        .success_add.hide-initial {
            /* Dùng để ẩn hẳn sau animation FadeOut (đảm bảo display: none) */
            display: none !important;
        }
        
        .success_add_header {
            height: 60px;
            width: 100%;
            position: relative;
            margin-bottom: 10px;
        }

        .success_add_header div {
            height: 60px;
            width: 60px;
            background: #28a745;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            border-radius: 50%;
            position: absolute;
            left: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 3px 6px rgba(40, 167, 69, 0.4);
        }

        .success_add_body {
            text-align: center;
            color: #155724;
            width: 100%;
            margin-top: 10px;
        }

        .success_add_body h3 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
            color: #28a745;
        }
        
        .success_add_body p {
            margin-top: 5px;
            font-size: 1.6rem;
        }

        .closeAdd {
            width: 80%;
            height: 40px;
            margin-top: 20px;
            border: none;
            font-weight: 600;
            background: #28a745;
            color: #fff;
            border-radius: 5px;
            transition: background-color var(--transition-speed);
            cursor: pointer;
            font-size: 1.6rem;
        }

        .closeAdd:hover {
            background: #1e7e34;
        }

    </style>
@endsection


@section('main')
    @if(!empty($foundProduct))
        <div class="product-detail">
            {{-- MODAL THÔNG BÁO THÀNH CÔNG --}}
            <div id="successModal" class="success_add">
                <div class="success_add_header">
                    <div><i class="fa-solid fa-check"></i></div>
                </div>
                <div class="success_add_body">
                    <h3>THÀNH CÔNG</h3>
                    <p>Thêm sản phẩm vào giỏ hàng thành công!</p>
                    <button class="closeAdd">OK</button>
                </div>
            </div>

            {{-- TOP SECTION: ẢNH VÀ THÔNG TIN MUA HÀNG --}}
            <div class="top">
                <div class="left">
                    <div class="img">
                        <img src="{{$foundProduct -> image}}" alt="{{$foundProduct -> title}}">
                    </div>
                </div>

                <form method="POST" action="{{route('addToCart', ['productId' => $foundProduct -> id])}}" class="right">
                    <a href="{{ route('product_favourite', ['slug' => $foundProduct->slug]) }}" class="favourite_btn">
                        @if(count($isFavourite) > 0)
                            <i class="active fa-solid fa-heart"></i>
                        @else
                            <i class="fa-regular fa-heart"></i>
                        @endif
                    </a>

                    <div class="name">
                        <h3>{{$foundProduct -> title}}</h3>
                    </div>

                    <div class="select">
                        @if(!empty($foundProduct -> discount))
                            <p>
                                Khuyến mãi: 
                                <span class="discount-badge">
                                    -{{$foundProduct -> discount}}%
                                </span>
                            </p>
                        @endif
                        <select name="size" required>
                            <option value="">-Chọn Size sản phẩm-</option>
                            @foreach($size_list as $size)
                                <option value="{{$size}}">{{$size}}</option>
                            @endforeach
                        </select>
                        <select name="color" required>
                            <option value="">-Chọn Màu sắc-</option>
                            @foreach($color_list as $color)
                                <option value="{{$color}}">{{$color}}</option>
                            @endforeach
                        </select>
                        <p class="price">
                            @if(!empty($foundProduct -> discount))
                                <span>Giá gốc: {{number_format($foundProduct -> price)}}đ</span>
                                <span>Giá mới: {{number_format($foundProduct -> price - $foundProduct -> price * $foundProduct -> discount / 100)}}đ</span>
                            @else
                                <span></span>
                                <span>Giá bán: {{number_format($foundProduct -> price)}}đ</span>
                            @endif
                        </p>
                    </div>

                    @csrf
                    @method('POST')
                    @if($foundProduct -> quantity > 0)
                        <button type="submit">
                            <i class="fa-solid fa-bag-shopping"></i> Thêm vào giỏ hàng
                        </button>
                    @else
                        <h1>Hết Hàng</h1>
                    @endif
                    
                </form>
            </div>

            {{-- SẢN PHẨM GỢI Ý --}}
            @if(!empty($suggestProducts) && count($suggestProducts) > 0)
                <div>
                    <h3>Có thể bạn quan tâm</h3>
                    <div class="suggest_list">
                        @foreach($suggestProducts as $item)
                            <a href="{{ route('product_detail', ['slug' => $item->slug]) }}" class="suggest_item">
                                <img src="{{$item -> image}}" alt="{{$item -> title}}">
                                <p>{{$item -> title}}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- BOTTOM SECTION: TABS NỘI DUNG --}}
            <div class="bottom">
                <div class="control">
                    <p class="active"><a href="#description">Mô tả sản phẩm</a></p>
                    <p><a href="#guide">Hướng dẫn mua hàng</a></p>
                    <p><a href="#review">Đánh giá</a></p>
                </div>

                <div class="content page-1 active-page">
                    <p><b>{!!$foundProduct -> description!!}</b></p>
                    <p>{!!$foundProduct -> content!!}</p>
                </div>

                <div class="content page-2">
                    <h1>Hướng dẫn đặt giày trực tuyến</h1>
                    <p>Chào mừng đến với trang web của chúng tôi! Dưới đây là hướng dẫn đơn giản để đặt giày trực tuyến:</p>

                    <ol>
                        <li>Truy cập vào trang web của chúng tôi: <a href="https://www.example.com">www.example.com</a>.</li>
                        <li>Tìm kiếm sản phẩm giày bạn muốn mua bằng cách sử dụng hộp tìm kiếm hoặc duyệt qua danh mục sản phẩm.</li>
                        <li>Chọn sản phẩm giày bạn muốn mua bằng cách nhấp vào hình ảnh hoặc tên sản phẩm để xem thông tin chi tiết.</li>
                        <li>Chọn kích cỡ và màu sắc phù hợp sau đó nhấp vào nút "Thêm vào giỏ hàng".</li>
                        <li>Kiểm tra lại đơn hàng của bạn bằng cách nhấp vào biểu tượng giỏ hàng ở góc trên bên phải của trang web.</li>
                        <li>Điền thông tin giao hàng và thanh toán, sau đó nhấp vào nút "Hoàn tất đơn hàng".</li>
                        <li>Xác nhận đơn hàng của bạn và chờ nhận xác nhận đặt hàng qua email của bạn.</li>
                        <li>Chờ đợi sản phẩm giày của bạn được giao đến và thưởng thức.</li>
                    </ol>

                    <p>Nếu bạn cần hỗ trợ thêm, vui lòng liên hệ với chúng tôi qua số điện thoại: 0123 456 789 hoặc email: support@example.com.</p>
                </div>

                <div class="content page-3">
                    <div class="statist">
                        {{-- THỐNG KÊ ĐÁNH GIÁ CHUNG --}}
                        <div class="common">
                            <div class="star">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $star_avg)
                                        <i class="active fa-solid fa-star"></i>
                                    @else
                                        <i class="fa-solid fa-star"></i>
                                    @endif
                                @endfor
                            </div>
                            <p>({{count($reviews)}} Đánh giá)</p>
                        </div>

                        {{-- KHU VỰC NGƯỜI DÙNG TỰ ĐÁNH GIÁ --}}
                        <form method="POST" action="{{route('handle-review')}}" class="reviewself">
                            @method('POST')
                            @csrf
                            <input type="hidden" name="product_id" value="{{$foundProduct -> id}}">

                            @if(auth() -> guard('web') -> check())
                                <h3>Đánh giá của bạn</h3>
                                <div class="star">
                                    @php
                                        $rating = optional($reviewself)->rating ?? 0;
                                    @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star {{ $i <= $rating ? 'active' : '' }}" onclick="changeStar(this)" data-value="{{$i}}"></i>
                                    @endfor
                                </div>
                                <input type="hidden" name="id" value="{{optional($reviewself)->id ?? ''}}">
                                <input type="text" name="review_title" placeholder="VD: Sản phẩm tốt..." value="{{optional($reviewself)->review_title ?? ''}}"/>
                                <textarea rows="4" style="margin-top: 4px; width: 100%; padding: 0 5px" name="review_content">{{optional($reviewself)->review_content ?? ''}}</textarea>
                                <input type="hidden" name="star" class="star_num" value="{{$rating}}">
                                <button type="submit">Gửi đánh giá</button>
                            @else
                                <p style="font-size: 1.5rem; color: var(--accent-color);">Vui lòng <a href="{{ route('login-form') }}" style="font-weight: 600; text-decoration: underline;">Đăng nhập</a> để gửi đánh giá của bạn.</p>
                            @endif
                        </form>
                    </div>

                    {{-- DANH SÁCH REVIEW --}}
                    <div>
                        @if(count($reviews) > 0)
                            @foreach($reviews as $review)
                                <div class="user-review">
                                    <div class="left">
                                        <img src="{{$review->user->thumbnail ?? '/images/default-avatar.png'}}" alt="Avatar">
                                    </div>
                                    <div class="right">
                                        <p><b>{{$review -> user -> name}}</b> &nbsp; <i style="font-size: 14px">{{date('d/m/Y', strtotime($review->created_at))}}</i></p>
                                        <div class="star">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review -> rating)
                                                    <i class="active fa-solid fa-star"></i>
                                                @else
                                                    <i class="fa-solid fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <div class="des">
                                            <p>{{$review -> review_title}}</p>
                                            <p>{{$review -> review_content}}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p style="text-align: center; color: #6c757d;">Chưa có đánh giá nào cho sản phẩm này.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection


@section('scripts')
    <script>
        // --- LOGIC ĐÁNH GIÁ SAO ---
        const reviewselfContainer = document.querySelector('.reviewself .star');
        const reviewselfStars = reviewselfContainer ? reviewselfContainer.querySelectorAll('i') : [];
        const starNumInput = document.querySelector('.reviewself .star_num');

        function changeStar(clickedStar) {
            if (!reviewselfStars.length) return; 
            const ratingValue = parseInt(clickedStar.getAttribute('data-value'));
            
            reviewselfStars.forEach((starIcon) => {
                const iconValue = parseInt(starIcon.getAttribute('data-value'));
                if (iconValue <= ratingValue) {
                    starIcon.classList.add('active');
                } else {
                    starIcon.classList.remove('active');
                }
            });
            
            if (starNumInput) {
                starNumInput.value = ratingValue;
            }
        }
        window.changeStar = changeStar; 

        // --- LOGIC XỬ LÝ TABS ---
        function handleChangeHash() {
            var newHash = window.location.hash || '#description';
            var controls = document.querySelectorAll('.bottom .control > p'); 
            var contents = document.querySelectorAll('.bottom .content');
            
            controls.forEach(function(control) {
                control.classList.remove('active');
            });
            contents.forEach(function(content) {
                content.classList.remove('active-page');
            });
            
            if (newHash === '#guide') {
                controls[1].classList.add('active');
                contents[1].classList.add('active-page');
            } else if (newHash === '#review') {
                controls[2].classList.add('active');
                contents[2].classList.add('active-page');
            } else {
                controls[0].classList.add('active');
                contents[0].classList.add('active-page');
            }
        }

        document.addEventListener("DOMContentLoaded", handleChangeHash);
        window.addEventListener("hashchange", handleChangeHash);


        // --- LOGIC XỬ LÝ MODAL THÔNG BÁO THÀNH CÔNG (FIX LỖI NHÁY) ---
        const successModal = document.getElementById('successModal');
        const closeButton = document.querySelector('.closeAdd');
        const hasSuccessSession = @json($hasSuccessSession);
        
        function hideSuccessModal() {
            if (successModal) {
                successModal.classList.remove('show');
                successModal.classList.add('hide'); 
            }
        }

        if (successModal) {
            successModal.addEventListener('animationend', (e) => {
                // Kiểm tra xem animation kết thúc có phải là animation ẩn không
                if (e.animationName === 'modalFadeOut') {
                    successModal.classList.remove('hide');
                    // Sử dụng class hide-initial để đảm bảo display: none
                    successModal.classList.add('hide-initial'); 
                }
            });
        }
        
        if (hasSuccessSession) {
            setTimeout(() => {
                if(successModal) {
                    // Loại bỏ class ẩn ban đầu và bắt đầu hiển thị
                    successModal.classList.remove('hide-initial');
                    successModal.classList.add('show');
                }
            }, 0);
            
            if (closeButton) {
                closeButton.addEventListener('click', hideSuccessModal);
            }
            
            // Tự động ẩn sau 5 giây
            setTimeout(hideSuccessModal, 5000);
        }
    </script>
@endsection