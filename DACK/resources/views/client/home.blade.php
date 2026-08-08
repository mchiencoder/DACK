<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cửa Hàng Nội Thất Cao Cấp</title>
    <!-- Nhúng CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-5 text-uppercase">Siêu Thị Nội Thất</h1>

        <div class="row">
            <!-- Cột Trái: Chứa bộ lọc và tìm kiếm -->
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Bộ Lọc Sản Phẩm</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('home') }}" method="GET">
                            <div class="mb-3">
                                <label class="form-label">Tìm kiếm</label>
                                <input type="text" name="search" class="form-control" placeholder="Nhập tên nội thất..." value="{{ request('search') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Danh mục</label>
                                <select name="category_id" class="form-select">
                                    <option value="">-- Tất cả danh mục --</option>
                                    @foreach($categories as $cate)
                                        <option value="{{ $cate->id }}" {{ request('category_id') == $cate->id ? 'selected' : '' }}>
                                            {{ $cate->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Áp dụng lọc</button>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100 mt-2">Xóa bộ lọc</a>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Cột Phải: Hiển thị 8 Sản phẩm / Trang -->
            <div class="col-md-9">
                <div class="row">
                    @forelse($products as $pro)
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 shadow-sm">
                                <!-- Hiển thị ảnh -->
                                @if($pro->image)
                                    <img src="{{ asset('storage/' . $pro->image) }}" class="card-img-top" alt="{{ $pro->name }}" style="height: 180px; object-fit: cover;">
                                @else
                                    <img src="https://via.placeholder.com/150" class="card-img-top" alt="No image" style="height: 180px; object-fit: cover;">
                                @endif

                                <div class="card-body">
                                    <h6 class="card-title text-truncate" title="{{ $pro->name }}">{{ $pro->name }}</h6>
                                    <p class="card-text text-danger fw-bold">{{ number_format($pro->price, 0, ',', '.') }} đ</p>
                                </div>
                                <div class="card-footer bg-white border-0 text-center">
                                    <!-- Nút Mua Hàng (Thành viên 2 sẽ gắn link vào form này ở STT 4) -->
                                    <form action="#" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $pro->id }}">
                                        <button class="btn btn-outline-dark btn-sm w-100">Thêm vào giỏ</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning text-center">Không tìm thấy sản phẩm nội thất nào phù hợp.</div>
                        </div>
                    @endforelse
                </div>

                <!-- Hiển thị thanh phân trang Bootstrap -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
