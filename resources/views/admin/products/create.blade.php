@extends('layouts.admin-layout')

@php
    $page_title = "Quản lý sản phẩm";
    $sub_page_title = "Thêm sản phẩm";
@endphp

@section('main')
    @if(count($categories) > 0)
        <form id="addProductForm" action="{{route('admin.product.handleCreate')}}" method="post" enctype = "multipart/form-data">
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-20">
                        <div class="card-body">

                            <h4 class="mt-0 header-title">Basic Information</h4>
                            <p class="text-muted m-b-30 font-14">Fill all information below</p>

                            <div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="title">Tên sản phẩm</label>
                                            <input id="title" name="title" type="text" class="form-control" required>
                                            <span id="titleError" class="text-danger small"></span> 
                                        </div>
                                        <div class="form-group">
                                            <label for="price">Giá bán</label>
                                            <input id="price" name="price" type="text" class="form-control" required>
                                            <span id="priceError" class="text-danger small"></span> 
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="description">Mô tả</label>
                                            <textarea class="form-control" name = "description" id="description" rows="5"></textarea>
                                        </div>
                                    </div>
                                    
                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="quantity">Số lượng</label>
                                            <input id="quantity" name="quantity" type="text" class="form-control" required>
                                            <span id="quantityError" class="text-danger small"></span> 
                                        </div>
                                        
                                        <div class="form-group">
                                            <label class="control-label">Danh mục</label>
                                            <select class="form-control select2" name = "category" id="categorySelect" required>
                                                <option value="">-- Chọn danh mục --</option> 
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->title }}</option>
                                                @endforeach
                                            </select>
                                            <span id="categoryError" class="text-danger small"></span>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Hình ảnh</label> <br/>
                                            
                                            <br/>
                                            <input type="file" name="upload_image" id="upload_image" class="btn btn-purple m-t-10 waves-effect waves-light" required>
                                            <span id="imageError" class="text-danger small"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="content">Content</label>
                                            <textarea class="form-control" name = "content" id="content" rows="5"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="discount">Giảm giá (%)</label>
                                            <input type="number" name = "discount" id="discount" min = "0" max = "100" value="0">
                                            <span id="discountError" class="text-danger small"></span>
                                        </div>
                                    </div>
                                    </div>

                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h4 class="mt-0 header-title">Meta Data (Optional)</h4>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="meta_title">Meta title</label>
                                                    <input id="meta_title" name="meta_title" type="text" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label for="meta_keywords">Meta Keywords</label>
                                                    <input id="meta_keywords" name="meta_keywords" type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="meta_description">Meta Description</label>
                                                    <textarea class="form-control" name = "meta_description" id="meta_description" rows="5"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-success waves-effect waves-light">Create</button>
                                <button type="button" onclick="window.location.href='{{route('admin.products')}}'" class="btn btn-secondary waves-effect">Cancel</button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            @csrf
        </form>
    @endif
    
    @if(!count($categories))
        <h3>Vui lòng <a href="{{route('admin.category.create')}}">thêm Danh mục</a> trước khi tạo Sách</h3>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('addProductForm');
            if (!form) return; // Thoát nếu form không tồn tại (trường hợp không có danh mục)

            form.addEventListener('submit', function (e) {
                // Ngăn chặn submit mặc định
                e.preventDefault(); 
                
                // Hàm validation chính
                if (validateForm()) {
                    // Nếu validate thành công, submit form
                    form.submit();
                } else {
                    // Nếu validate thất bại, thông báo (hoặc đã thông báo lỗi trong validateForm)
                    alert('Vui lòng điền đầy đủ và chính xác các thông tin bắt buộc.');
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
                return /^\d+(\.\d+)?$/.test(str) && parseFloat(str) > 0;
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

                // 2. Giá bán (price) - Bắt buộc và phải là số > 0
                const priceInput = document.getElementById('price');
                const price = priceInput.value.trim();
                if (price === '') {
                    setError('price', 'Giá bán không được để trống.');
                    isValid = false;
                } else if (!isNumeric(price)) {
                    setError('price', 'Giá bán phải là một số dương.');
                    isValid = false;
                }

                // 3. Số lượng (quantity) - Bắt buộc và phải là số nguyên >= 0
                const quantityInput = document.getElementById('quantity');
                const quantity = quantityInput.value.trim();
                if (quantity === '') {
                    setError('quantity', 'Số lượng không được để trống.');
                    isValid = false;
                } else if (!/^\d+$/.test(quantity) || parseInt(quantity) < 0) {
                    setError('quantity', 'Số lượng phải là số nguyên không âm.');
                    isValid = false;
                }

                // 4. Danh mục (category) - Bắt buộc
                const categorySelect = document.getElementById('categorySelect');
                if (categorySelect.value === '' || categorySelect.value === '0') {
                    setError('category', 'Vui lòng chọn một Danh mục.');
                    isValid = false;
                }

                // 5. Hình ảnh (upload_image) - Bắt buộc
                const imageFile = document.getElementById('upload_image');
                if (imageFile.files.length === 0) {
                    setError('image', 'Vui lòng chọn hình ảnh cho sản phẩm.');
                    isValid = false;
                }

                // 6. Giảm giá (discount) - Phải là số nguyên từ 0 đến 100
                const discountInput = document.getElementById('discount');
                const discount = discountInput.value.trim();
                const discountNum = parseInt(discount);

                if (discount === '' || !Number.isInteger(discountNum) || discountNum < 0 || discountNum > 100) {
                    setError('discount', 'Giảm giá phải là số nguyên từ 0 đến 100.');
                    isValid = false;
                }


                // Thêm các validation khác nếu cần

                return isValid;
            }
        });
    </script>
</div>
@endsection