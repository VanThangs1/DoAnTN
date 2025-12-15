@extends('layouts.user-layout')

@section('style')
    <style>
        .main-content {
            min-height: 300px;
            padding-left: 20px;
        }

        .cart {
            border: 1px solid #ccc;
            min-height: 300px;
            padding: 10px 13px;
        }

        .cart .title {
            margin-top: 5px;
            margin-bottom: 10px;
            font-size: 2rem;
            font-weight: 500;
        }

        .cart .contai {
            margin: 7px 0;
        }

        .cart .contai .cart-content {

        }

        .cart-content .right .total-price,
        .cart-content .left .cart-header {
            background-color: #fff;
            border-radius: 5px;
            padding: 13px 20px;
        }
        .cart-content .left .cart-body {
            background-color: #fff;
            border-radius: 5px;
            padding: 10px 0;
        }

        .cart-content .left .cart-header {
            margin-bottom: 10px;
            padding: 13px;
            display: flex;
            justify-content: space-between;
        }

        .cart-body .product-item {
            display: flex;
            padding: 7px 0;
        }

        .cart .info {
            flex:1;
            display: flex;
        }
        .cart .info img {
            height: 70px;

        }

        .cart .item-action {
            width: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .cart .item-action button {
            border: none;
            background-color: transparent;
            font-size: 2rem;
            color: red;
            cursor: pointer;
        }

        .cart .item-action button:hover {
            opacity: 0.8;
        }

        .cart .item-total {
            width: 180px;
            padding-left: 7px;
        }

        .cart-body .item-total {
            color: #146EBE;
            font-size: 1.7rem;
            font-weight: 500;
        }

        .cart .item-total,
        .cart .item-quantity {
            display: flex;
            align-items: center;
        }

        .cart .item-action button:focus,
        .cart-content .select input[type="checkbox"]:focus {
            outline: none;
        }


        .cart-content .select {
            width: 20px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-content .select input[type="checkbox"] {
            height: 1.6rem;
            width: 1.6rem;
        }

        .cart-content .select input[type="checkbox"]:checked {
            background: red;
        }

        .cart .item-quantity {
            width: 140px;
            padding-left: 7px;

        }

        .cart .item-size {
            width: 80px;
            padding-left: 7px;
            display: flex;
            align-items: center;
        }

        .detail-info  {
            flex: 1;
            padding-top: 5px;
            padding-left: 20px;

        }

        .detail-info .price {
            display: flex;
            align-items: flex-end;
            margin-top: 20px;
        }

        .detail-info .price .real-price {
            color: #000;
            font-size: 1.5rem;
            font-weight: 500;
            padding-right: 7px;
        }

        .detail-info .price .old-price {
            color: #8491A3;
            font-weight: 300;
            font-size: 1.3rem;
            text-decoration: line-through;
        }

        .product-item {
            padding: 13px 0;
            border-bottom: 1px solid #ccc;
        }

        .product-item:nth-last-child(1) {
            border: none;
            padding-bottom: 0;
        }

        .right .total-price {
            display: flex;
            flex-direction: column;

        }

        .right .total-price h3 {
            font-size: 1.8rem;
            padding-bottom: 5px;
            font-weight: 400;
            border-bottom: 1px solid #ccc;
            margin-bottom: 13px;
        }

        .right .total-price .pay-price {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .cart a {
            text-decoration: none;
            color: #000;
            font-size: 1.6rem;

        }

        .cart a:hover {
            color: #146EBE;
            text-decoration: underline;
        }

        .btn-pay {
            height: 40px;
            border: none;
            border-radius: 5px;
            background: #ddd;
            font-size: 1.6rem;
            color: #fff;
            cursor: pointer;
        }

        .btn-pay:focus {
            outline: none;
        }

        .right .total-price .pay-price .btn-active {
            background-color: var(--primary-color-1);
        }

        .pay-price p:nth-child(1) {
            font-weight: bold;
        }

        .pay-price p:nth-child(2) {
            color: #146EBE;
            font-size: 1.7rem;
            font-weight: 500;
        }

        .btn-pay-enabled {
            background: #146EBE;
        }

        .btn-pay {
            transition: all 0.2s ease-in-out;
        }

        .btn-pay:hover {
            opacity: 0.9;
        }

        .cart input[type="number"] {
            width: 100px!important;
            height: 30px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #fff;
            color: #333;
            font-size: 14px;
            text-align: left;
            cursor: pointer;
        }

        .cart input[type="checkbox"] {
            cursor: pointer;
        }

        .warn {
            font-size: 1.4rem;
            opacity: 0.8;
            margin-bottom: 7px;
            margin-top: 13px;
        }

        .warn i {
            opacity: 0.6;
        }

        .payment-info {
            background-color: #fff;
            border-radius: 5px;
            padding: 13px 20px;
            margin-top: 7px;
        }

        .info-payment {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-gap: 20px;
            margin-top: 17px;
            margin-bottom: 13px;
        }

        .cart .box {
            font-size: 1.7rem;
            display: flex;
            flex-direction: column;
        }

        .cart .box input {
            padding: 0 7px;
            margin-top: 5px;
            height: 35px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .cart .box input:focus {
            outline: 1px solid #333;
        }

        .cart .box textarea {
            padding: 5px 7px;
            border-radius: 5px;
        }

        .cart .box label {
            margin-top: 7px;
            margin-bottom: 5px;
        }

        .cart .box textarea:focus {
            font-size: 1.6rem;
            outline: 1px solid #333;
        }

        .box > select {
            padding: 0 7px;
            margin-top: 5px;
            height: 35px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .right .payment-info{
            margin-bottom: 10px;
            margin-top: 0;
        }

        .right .payment-info h4 {
            margin-bottom: 13px;
        }

        .right .payment-info > div {
            display: flex;
            align-items: center;
            font-size: 1.5rem;
            margin-bottom: 10px;
            cursor: pointer;
        }

        .right .payment-info label {
            cursor: pointer;
        }

        .right .payment-info > div i {
            margin-right: 5px;
            margin-left: 10px;

        }

    </style>
@endsection

@section('main')
    <div class="main-content">
        <form class="cart" action = "{{route('submitOrder')}}" method = "POST">
            <div class="contai">
                <h2 class="title">
                    ĐƠN HÀNG
                </h2>
                <div class="cart-content">
                    <div class="left">
                        <div class="cart-header">
                            <div class = "info" style = "margin-left: 7px">
                                <span style = "font-weight: 500">Thông tin đơn hàng ({{$count}} sản phẩm)</span>
                            </div>
                            <div class = "item-size">
                                <span>Size</span>
                            </div>
                            <div class = "item-quantity">
                                <span>Số lượng</span>
                            </div>
                            <div class = "item-total">
                                <span>Thành tiền</span>
                            </div>
                        </div>
                        <div class="cart-body">
                            @php
                                $total = 0;
                            @endphp
                            @foreach($productsInCart as $product)
                                <div class="product-item" data-product-id = "{{$product -> id}}">
                                    <div class="info">
                                        <div class="detail-info">
                                            <div class="name"><a target = "_blank" href="{{route('product_detail', ['slug' => $product -> slug])}}">{{$product -> title}}({{$product -> product_color}})</a></div>
                                            <div class="price">
                                                @if($product -> discount)
                                                    <p class="real-price">{{number_format($product -> price - $product -> price * $product -> discount / 100)}} ₫</p>
                                                    <p class="old-price">{{number_format($product -> price)}} ₫</p>
                                                @else
                                                    <p class="real-price">{{number_format($product -> price)}} ₫</p>
                                                    <p class="old-price"></p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class = "item-size">
                                        {{$product -> product_size}}
                                    </div>
                                    <div class = "item-quantity">
                                        {{$product -> quantityInCart}}
                                    </div>

                                    <div class = "item-total">
                                        @php
                                            $productTotal = ($product -> price - $product -> price * $product -> discount / 100) * $product -> quantityInCart;
                                            $total += $productTotal;
                                            // $count++; // Bỏ dòng này vì $count đã được truyền và không nên bị tăng trong view
                                        @endphp
                                        {{number_format($productTotal)}} ₫
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="payment-info">
                            <h4>Thông tin giao hàng</h4>
                            <div class="info-payment">
                                <div>
                                    <div class="box">
                                        <label for="full_name">Họ, tên người nhận</label>
                                        <input required id = "name" name = "full_name" value = "{{Auth::guard('web') -> user() -> name}}" type="text">
                                    </div>
                                    <div class="box">
                                        <label for="phone_number">Điện thoại</label>
                                        <input required  type="text" id = "phone_number" name = "phone_number" value = "{{Auth::guard('web') -> user() -> phone_number}}">
                                    </div>
                                    <div class="box">
                                        <label for="email">Email</label>
                                        <input required type="text" id = "email" name = "email" value = "{{Auth::guard('web') -> user() -> email}}">
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <label for="shipping_address">Địa chỉ nhận hàng</label>
                                        <select name="province" id="province" required>
                                            <option value="" disabled selected hidden>Tỉnh/Thành phố</option>
                                            <input hidden type="text" name="province_name" id = 'province_name'>
                                        </select>

                                        <select name="commune" id="commune" required>
                                            <option value="" disabled selected hidden>Xã/Phường</option>
                                            <input hidden type="text" name="commune_name" id = 'commune_name'>
                                        </select>
                                        <input required type="text" placeholder = "Địa chỉ chi tiết" id = "shipping_address" name = "shipping_address" value = "{{Auth::guard('web') -> user() -> address}}">
                                    </div>

                                </div>
                            </div>
                            <div class="box">
                                <label for="">Ghi chú</label>
                                <textarea name="note" id="" cols="30" rows="10"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="right">
                        <div class="payment-info">
                            <h4>Phương thức thanh toán</h4>
                            <div>
                                <input type="radio" checked value = "1" name="pay_method" id="payment_method1" />
                                <label for="payment_method1"><i class="fa-solid fa-money-bills"></i> Thanh toán khi nhận hàng</label>
                            </div>
                            <div>
                                <input type="radio" value = "2" name="pay_method" id="payment_method2" />
                                <label for="payment_method2"><i class="fa-solid fa-building-columns"></i> Thanh toán ngân hàng nội địa</label>
                            </div>
                        </div>
                        <div class="total-price">
                            <h3>Thành tiền</h3>
                            <div class="pay-price">
                                <p>Tổng Số Tiền</p>
                                <p>{{number_format($totalPrice)}} ₫</p>
                            </div>
                            @if(!Auth::guard('web') -> check())
                                <p class = "warn"><i class="fa-solid fa-circle-exclamation"></i> Vui lòng đăng nhập tài khoản trước khi thanh toán!</p>
                            @endif
                            <button class = "btn-pay btn-pay-enabled">
                                ĐẶT HÀNG
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @csrf
            @method('POST')
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        // Sửa lỗi: Đổi tên biến trợ giúp từ $ thành select để tránh xung đột (SyntaxError)
        const select = selector => document.querySelector(selector);

        const host = 'https://provinces.open-api.vn/api/v2/';

        // Lắng nghe sự kiện thay đổi phương thức thanh toán
        const paymentMethodRadios = document.getElementsByName('pay_method');
        paymentMethodRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                handlePaymentMethodChange(radio.value);
            });
        });

        // Hàm fetch dữ liệu
        async function fetchData(apiUrl) {
            try {
                const response = await fetch(apiUrl);
                if (!response.ok) {
                    throw new Error('Failed to fetch data');
                }
                const data = await response.json();
                return data;
            } catch (error) {
                console.error('Error fetching data:', error);
                throw error;
            }
        }

        // Hàm xử lý khi có sự thay đổi phương thức thanh toán
        function handlePaymentMethodChange(selectedValue) {
            if (selectedValue === '1') {
                select('.btn-pay').innerText = 'ĐẶT HÀNG';
            } else if (selectedValue === '2') {
                select('.btn-pay').innerText = 'THANH TOÁN';
            }
        }

        // Hàm trích xuất mã tỉnh từ chuỗi value
        function getProvinceCode(inputString) {
            // Giá trị là "code-name"
            return inputString.split("-")[0];
        }

        // 1. Cập nhật dropdown Tỉnh/Thành phố
        function handleUpdateProvince() {
            // Lấy danh sách tất cả các tỉnh (API /p)
            fetchData(host + 'p')
            .then(data => {
                const $provinceSelect = select('#province');
                // Xóa các option cũ trước khi thêm mới (trừ option mặc định)
                $provinceSelect.innerHTML = '<option value="" disabled selected hidden>Tỉnh/Thành phố</option>';

                for (let i = 0; i < data.length; i++) {
                    // Lưu 'code' và 'name' của tỉnh vào value
                    $provinceSelect.innerHTML += `<option value="${data[i].code}-${data[i].name}">${data[i].name}</option>`;
                }
            })
            .catch(error => {
                console.error('Error in handleUpdateProvince:', error);
            });
        }

        // Gọi lần đầu để load tỉnh
        handleUpdateProvince();

        // 2. Cập nhật dropdown Xã/Phường dựa trên Tỉnh đã chọn (Sử dụng depth=2)
        function handleUpdateCommuneDirect() {
            const $provinceSelect = select('#province');
            const $communeSelect = select('#commune');
            const $provinceNameInput = select('#province_name');
            const selectedValue = $provinceSelect.value;

            // Đặt lại commune về trạng thái mặc định
            $communeSelect.innerHTML = '<option value="" disabled selected hidden>Xã/Phường</option>';
            select('#commune_name').value = '';

            if (!selectedValue) {
                $provinceNameInput.value = '';
                return;
            }

            const provinceCode = getProvinceCode(selectedValue);
            const provinceName = $provinceSelect.options[$provinceSelect.selectedIndex].text;

            // Cập nhật input hidden tên Tỉnh
            $provinceNameInput.value = provinceName;

            // Gọi API với depth=2 để lấy danh sách xã/phường trực tiếp
            fetchData(host + 'p/' + provinceCode + '?depth=2')
            .then(provinceData => {
                // provinceData là object của tỉnh, chứa mảng wards
                // Lọc bỏ Huyện/Quận vì API mới bỏ cấp này
                const wards = provinceData.wards || [];

                for (let i = 0; i < wards.length; i++) {
                    // Lưu 'code' và 'name' của xã/phường vào value
                    $communeSelect.innerHTML += `<option value="${wards[i].code}-${wards[i].name}">${wards[i].name}</option>`;
                }
            })
            .catch(error => {
                console.error('Error in handleUpdateCommuneDirect:', error);
                $communeSelect.innerHTML = '<option value="" disabled selected hidden>Không tải được Xã/Phường</option>';
            });
        }

        // 3. Cập nhật input hidden tên Xã/Phường khi chọn Xã/Phường
        function handleCommuneNameUpdate() {
            const $communeSelect = select('#commune');
            const $communeNameInput = select('#commune_name');

            if ($communeSelect.value) {
                // Tên xã/phường nằm trong text của option
                $communeNameInput.value = $communeSelect.options[$communeSelect.selectedIndex].text;
            } else {
                $communeNameInput.value = '';
            }
        }


        // Gắn sự kiện: Khi Tỉnh thay đổi, cập nhật Xã/Phường
        select('#province').addEventListener('change', handleUpdateCommuneDirect);

        // Gắn sự kiện: Khi Xã/Phường thay đổi, cập nhật input hidden tên xã/phường
        select('#commune').addEventListener('change', handleCommuneNameUpdate);
    </script>
@endsection