<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h2>Thêm Danh Mục Nội Thất</h2>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Quay lại</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                <!-- Bắt buộc phải có @csrf để bảo mật form trong Laravel -->
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">Tên Danh Mục (*)</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="VD: Bàn, Ghế, Giường...">
                    <!-- Hiển thị lỗi nếu để trống -->
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Mô tả</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Nhập mô tả cho danh mục này...">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    Lưu Danh Mục
                </button>
            </form>
        </div>
    </div>
</div>
