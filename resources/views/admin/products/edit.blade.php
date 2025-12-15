@extends('layouts.admin-layout')

@php
    $page_title = "Quản lý đầu sách";
    $sub_page_title = "Sửa thông tin Sách";
@endphp

@section('main')
    <div class="row">
        <div class="col-12">
            <div class="card m-b-20">
                <div class="card-body">

                    <h4 class="mt-0 header-title">Basic Information</h4>
                    <p class="text-muted m-b-30 font-14">Fill all information below</p>

                    <form id="editProductForm" action = "{{route('admin.product.handleEdit', $foundProduct -> id)}}" method = "POST" enctype = "multipart/form-data">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="ISBN">Mã sản phẩm</label>
                                    <input type="text" disabled value = "{{$foundProduct -> id}}" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="title">Tên sản phẩm</label>
                                    <input id="title" name="title" type="text" value = "{{$foundProduct -> title}}" class="form-control" required>
                                    <span id="titleError" class="text-danger small"></span> 
                                </div>
                                
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="description">Mô tả</label>
                                    <textarea class="form-control" name = "description" id="description" rows="5">{{$foundProduct -> description}}</textarea>
                                </div>
                            </div>
                            
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="price">Giá bán</label>
                                    <input id="price" name="price" type="text" value = "{{($foundProduct -> price)}}" class="form-control" required >
                                    <span id="priceError" class="text-danger small"></span> 
                                </div>
                                <div class="form-group">
                                    <label for="quantity">Số lượng</label>
                                    <input id="quantity" name="quantity" type="text" value = "{{($foundProduct -> quantity)}}" class="form-control" required>
                                    <span id="quantityError" class="text-danger small"></span> 
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label">Danh mục</label>
                                    <select class="form-control select2" name = "category" id="categorySelect" required>
                                        <option value="">-- Chọn danh mục --</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $category->id == $foundProduct->category_id ? 'selected' : '' }}>
                                                {{ $category->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span id="categoryError" class="text-danger small"></span>
                                </div>

                                <div class="form-group">
                                    <label for="discount">Giảm giá (%)</label>
                                    <input type="number" value = "{{$foundProduct -> discount}}" id="discount" name = "discount" min = "0" class="form-control" max = "100">
                                    <span id="discountError" class="text-danger small"></span>
                                </div>

                                <div class="form-group">
                                    <label for="status">Trạng thái: &nbsp;</label>
                                    
                                    @if($foundProduct -> status == '1')
                                        <input type="checkbox" checked name = "status">
                                    @else 
                                        <input type="checkbox" name = "status">
                                    @endif 
                                </div>

                                <div class="form-group">
                                    <label for="hot">Sản phẩm hot: &nbsp;</label>
                                    @if($foundProduct -> hot == '1')
                                        <input type="checkbox" checked name = "hot">
                                    @else 
                                        <input type="checkbox" name = "hot">
                                    @endif 
                                </div>

                                <div class="form-group">
                                    <label for="content">Content</label>
                                    <textarea class="form-control" name = "content" id="content" rows="5">{{$foundProduct -> content}}</textarea>
                                </div>

                            
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Hình ảnh</label> <br/>
                                    <img src="{{$foundProduct -> image}}" alt="product img" class="img-fluid" style="max-width: 200px;" />
                                    <br/>
                                    <input type="file" name="upload_image" id="upload_image" class="btn btn-purple m-t-10 waves-effect waves-light">
                                    <span id="imageError" class="text-danger small"></span> 
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-body">
                                
                                <h4 class="mt-0 header-title">Meta Data</h4>
                                <p class="text-muted m-b-30 font-14">Fill all information below</p>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="meta_title">Meta title</label>
                                            <input id="meta_title" name="meta_title" type="text" value = "{{$foundProduct -> meta_title}}" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label for="meta_keywords">Meta Keywords</label>
                                            <input id="meta_keywords" name="meta_keywords"  type="text" value = "{{$foundProduct -> meta_keywords}}" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="meta_description">Meta Description</label>
                                            <textarea class="form-control" name = "meta_description" id="meta_description" rows="5">{{$foundProduct -> meta_description}}</textarea>
                                        </div>
                                    </div>
                                </div> 	
                            </div>
                        </div>
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success waves-effect waves-light">Save Changes</button>
                        <button type="button" onclick="window.location.href='{{route('admin.products')}}'" class="btn btn-secondary waves-effect">Cancel</button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('editProductForm');
            if (!form) return;

            form.addEventListener('submit', function (e) {
                // Ngăn chặn submit mặc định
                e.preventDefault(); 
                
                // Hàm validation chính
                if (validateForm()) {
                    // Nếu validate thành công, submit form
                    form.submit();
                } else {
                    alert('Vui lòng kiểm tra lại các thông tin bắt buộc và định dạng dữ liệu.');
                }
            });

            function setError(elementId, message) {
                const errorElement = document.getElementById(elementId + 'Error');
                if (errorElement) {
                    errorElement.textContent = message;
                }
            }

            function clearErrors() {
                const errorSpans = document.querySelectorAll('.text-danger');
                errorSpans.forEach(span => span.textContent = '');
            }

            function isNumeric(str) {
                // Kiểm tra chuỗi có phải là số (nguyên hoặc thập phân) và lớn hơn 0
                // Cho phép giá trị là số 0 cho trường hợp giá trị đang là 0
                return /^\d+(\.\d+)?$/.test(str) && parseFloat(str) >= 0;
            }

            function isIntegerNonNegative(str) {
                 // Kiểm tra chuỗi có phải là số nguyên không âm
                return /^\d+$/.test(str) && parseInt(str) >= 0;
            }

            function validateForm() {
                let isValid = true;
                clearErrors(); // Xóa tất cả các thông báo lỗi cũ

                // 1. Tên sản phẩm (title) - Bắt buộc
                const title = document.getElementById('title').value.trim();
                if (title === '') {
                    setError('title', 'Tên sản phẩm không được để trống.');
                    isValid = false;
                }

                // 2. Giá bán (price) - Bắt buộc và phải là số >= 0
                const priceInput = document.getElementById('price');
                const price = priceInput.value.trim();
                if (price === '') {
                    setError('price', 'Giá bán không được để trống.');
                    isValid = false;
                } else if (!isNumeric(price) || parseFloat(price) < 0) {
                    setError('price', 'Giá bán phải là một số không âm.');
                    isValid = false;
                }

                // 3. Số lượng (quantity) - Bắt buộc và phải là số nguyên >= 0
                const quantityInput = document.getElementById('quantity');
                const quantity = quantityInput.value.trim();
                if (quantity === '') {
                    setError('quantity', 'Số lượng không được để trống.');
                    isValid = false;
                } else if (!isIntegerNonNegative(quantity)) {
                    setError('quantity', 'Số lượng phải là số nguyên không âm.');
                    isValid = false;
                }

                // 4. Danh mục (category) - Bắt buộc
                const categorySelect = document.getElementById('categorySelect');
                if (categorySelect.value === '' || categorySelect.value === '0') {
                    setError('category', 'Vui lòng chọn một Danh mục.');
                    isValid = false;
                }

                // 5. Giảm giá (discount) - Phải là số nguyên từ 0 đến 100
                const discountInput = document.getElementById('discount');
                const discount = discountInput.value.trim();
                const discountNum = parseInt(discount);

                if (discount === '' || !Number.isInteger(discountNum) || discountNum < 0 || discountNum > 100) {
                    setError('discount', 'Giảm giá phải là số nguyên từ 0 đến 100.');
                    isValid = false;
                }

                // Lưu ý: Trường hình ảnh (upload_image) không bắt buộc khi Edit (vì hình cũ đã có)
                // Ta chỉ cần kiểm tra nếu người dùng CHỌN file mới, thì có thể thêm validation định dạng file nếu cần.

                return isValid;
            }
        });
    </script>
@endsection