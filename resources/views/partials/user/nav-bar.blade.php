@php
    // Danh sách Menu và Route
    $menu_list = [
        [
            "title" => "<i class='fa-solid fa-house'></i>",
            "link" => route('landing-page'),
            "route_name" => 'landing-page'
        ],
        [
            "title" => "GIỚI THIỆU",
            "link" => route('introduce'),
            "route_name" => 'introduce'
        ],
        [
            "title" => "ĐỊA CHỈ",
            "link" => route('address'),
            "route_name" => 'address'
        ],
        [
            "title" => "BÀI VIẾT",
            "link" => route('article'),
            "route_name" => 'article'
        ],
        [
            "title" => "SẢN PHẨM",
            "link" => route('home-page'),
            "route_name" => 'home-page'
        ],
    ];

    $cart_count = session()->get('cart') != null ? count(session()->get('cart')) : 0;
    $current_route = Route::currentRouteName();
@endphp

<div class="refined-nav-wrapper">
    <div class="refined-nav-container container">
        
        {{-- DANH SÁCH MENU CHÍNH --}}
        <nav class="refined-menu-links">
            @foreach($menu_list as $menu)
                @php
                    // Thêm class 'active' nếu route hiện tại khớp
                    $isActive = $current_route == $menu['route_name'] ? 'active-refined-link' : '';
                @endphp
                <a 
                    href="{{ $menu['link'] }}" 
                    class="refined-menu-item {{ $isActive }}"
                >
                    {!! $menu['title'] !!}
                </a>
            @endforeach
        </nav>
        
        {{-- NÚT GIỎ HÀNG --}}
        <div class="refined-nav-cart">
            <a class="refined-cart-btn" href="{{ route('cart') }}" title="Giỏ hàng">
                <i class="fa-solid fa-bag-shopping"></i>
                <span class="refined-cart-badge">{{ $cart_count }}</span>
            </a>
        </div>
    </div>
</div>