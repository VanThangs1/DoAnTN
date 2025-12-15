@extends('layouts.admin-layout')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .table td { vertical-align: middle; }
        .badge-soft-warning { background-color: rgba(255, 193, 7, 0.1); color: #ffc107; }
        .badge-soft-success { background-color: rgba(40, 167, 69, 0.1); color: #28a745; }
        .badge-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
        .badge-soft-primary { background-color: rgba(0, 123, 255, 0.1); color: #007bff; }
    </style>
@endsection

@php
    $page_title = "Quản lý đơn hàng";
    
    // Mảng map trạng thái sang class CSS và Text hiển thị
    // Bạn nên move cái này vào Model hoặc Helper trong tương lai
    $status_map = [
        'pending'   => ['class' => 'badge-soft-warning', 'text' => 'Đang xử lý'],
        'shipping'  => ['class' => 'badge-soft-primary', 'text' => 'Đang giao'],
        'completed' => ['class' => 'badge-soft-success', 'text' => 'Đã giao hàng'],
        'canceled'  => ['class' => 'badge-soft-danger',  'text' => 'Đã hủy'],
    ];
@endphp

@section('main')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">{{ $page_title }}</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Admin</a></li>
                    <li class="breadcrumb-item active">Đơn hàng</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="sr-only">Tìm kiếm</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
                                </div>
                                <input type="text" name="keyword" class="form-control" placeholder="Mã đơn, Tên khách hàng..." value="{{ request('keyword') }}">
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <select name="status" class="form-control custom-select">
                                <option value="">-- Tất cả trạng thái --</option>
                                @foreach($status_option as $status)
                                    <option value="{{ $status['title'] }}" {{ request('status') == $status['title'] ? 'selected' : '' }}>
                                        {{ $status['title'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <select name="sort" class="form-control custom-select">
                                @foreach($sort_option as $key => $label)
                                    <option value="{{ $key }}" {{ request('sort') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <button type="submit" class="btn btn-primary btn-block waves-effect waves-light">
                                <i class="mdi mdi-filter-outline mr-1"></i> Lọc
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatable" class="table table-hover table-centered table-nowrap mb-0">
                        <thead class="thead-light">
                        <tr>
                            <th style="width: 20px;">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </th>
                            <th>Mã đơn (ID)</th>
                            <th>Khách hàng</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Thanh toán</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                @php
                                    // Xác định màu badge
                                    // Giả sử $order->status trả về key như 'pending', 'completed'... 
                                    // Nếu DB lưu tiếng Việt thì bạn sửa key trong $status_map ở trên
                                    $statusInfo = $status_map[$order->status] ?? ['class' => 'badge-secondary', 'text' => $order->status];
                                @endphp
                                <tr>
                                    <td>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="orderCheck{{ $order->id }}">
                                            <label class="custom-control-label" for="orderCheck{{ $order->id }}"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.orders.detail', $order->id) }}" class="text-body font-weight-bold">
                                            #{{ $order->id }}
                                        </a>
                                    </td>
                                    <td>
                                        {{ $order->order_title }} <br>
                                        {{-- <small class="text-muted">{{ $order->billing_email }}</small> --}}
                                    </td>
                                    <td>
                                        {{ date('d/m/Y', strtotime($order->created_at)) }}<br>
                                        <small class="text-muted">{{ date('H:i', strtotime($order->created_at)) }}</small>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-primary">
                                            {{ number_format($order->total_amount, 0, ',', '.') }}đ
                                        </span>
                                    </td>
                                    <td>
                                        @if($order->payment_method == 'COD')
                                            <i class="mdi mdi-cash-multiple mr-1"></i> COD
                                        @else
                                            <i class="mdi mdi-credit-card-outline mr-1"></i> Banking
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $statusInfo['class'] }} font-size-12 p-2">
                                            {{ $statusInfo['text'] }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.orders.detail', $order->id) }}" class="btn btn-sm btn-outline-primary" data-toggle="tooltip" title="Chi tiết">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $order->id }}" data-toggle="tooltip" title="Xóa">
                                                <i class="mdi mdi-trash-can"></i>
                                            </button>
                                        </div>
                                        
                                        <form id="delete-form-{{ $order->id }}" action="{{ route('admin.orders.delete', $order->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-folder-open-outline font-size-40"></i>
                                            <p class="mt-2">Không tìm thấy đơn hàng nào.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="row mt-4">
                    <div class="col-sm-12 col-md-5">
                        <div class="dataTables_info">
                            Hiển thị {{ $orders->firstItem() }} đến {{ $orders->lastItem() }} của {{ $orders->total() }} đơn hàng
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <div class="float-md-right">
                             {{ $orders->appends(request()->all())->links('partials.admin.pagination') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Khởi tạo tooltip
            $('[data-toggle="tooltip"]').tooltip();

            // Xử lý nút xóa với SweetAlert
            $('.btn-delete').on('click', function(e) {
                e.preventDefault();
                let orderId = $(this).data('id');
                
                Swal.fire({
                    title: 'Bạn có chắc chắn?',
                    text: "Dữ liệu sẽ không thể khôi phục sau khi xóa!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Vâng, xóa nó!',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Submit form xóa
                        document.getElementById('delete-form-' + orderId).submit();
                    }
                })
            });
        });
    </script>
@endsection