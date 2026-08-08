<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h2>Chỉnh Sửa Danh Mục: <span class="text-primary">{{ $category->name }}</span></h2>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Quay lại</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf
                <!-- Bắt buộc khai báo method PUT cho luồng Update của Resource Controller -->
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Tên Danh Mục (*)</label>
                    <!-- Sử dụng hàm old() để giữ lại giá trị nếu submit bị lỗi, hoặc hiển thị tên hiện tại -->
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Mô tả</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $category->description) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Cập Nhật Thay Đổi
                </button>
            </form>
        </div>
    </div>
</div>
