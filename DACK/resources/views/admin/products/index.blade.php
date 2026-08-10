@extends('admin.layouts.app')

@section('title', 'Quản lý Sản phẩm')

@section('content')
    <!-- Phần Tiêu đề và Nút Thêm mới -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Danh sách Sản phẩm Nội thất</h3>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Thêm Sản phẩm
        </a>
    </div>

    <!-- Thông báo -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <strong>Thành công!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Bảng dữ liệu -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="text-center" style="width: 5%;">ID</th>
                            <th scope="col" class="text-center" style="width: 15%;">Hình ảnh</th>
                            <th scope="col" style="width: 25%;">Tên sản phẩm</th>
                            <th scope="col" style="width: 15%;">Danh mục</th>
                            <th scope="col" style="width: 15%;">Giá bán</th>
                            <th scope="col" class="text-center" style="width: 15%;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td class="text-center">{{ $product->id }}</td>

                                <!-- Đoạn mã xử lý ảnh đã được nâng cấp -->
                                <td class="text-center">
                                    @if($product->image)
                                        @php
                                            $imgUrl = str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image);
                                        @endphp
                                        <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                    @else
                                        <span class="badge bg-secondary">Chưa có ảnh</span>
                                    @endif
                                </td>

                                <td class="fw-bold text-dark">{{ $product->name }}</td>
                                <td>{{ $product->category->name ?? 'Không phân loại' }}</td>
                                <td class="text-danger fw-bold">{{ number_format($product->price, 0, ',', '.') }} VNĐ</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">Chưa có sản phẩm nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        @if(method_exists($products, 'links'))
            {{ $products->links('pagination::bootstrap-5') }}
        @endif
    </div>
@endsection
