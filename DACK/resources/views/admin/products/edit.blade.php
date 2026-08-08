<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h2>Chỉnh Sửa Nội Thất: {{ $product->name }}</h2>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Quay lại</a>
    </div>

    <!-- Bắt buộc có enctype để upload ảnh -->
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <!-- Hàm update trong resource controller yêu cầu method PUT -->
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Tên Sản Phẩm (*)</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Danh mục (*)</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $cate)
                    <option value="{{ $cate->id }}" {{ $product->category_id == $cate->id ? 'selected' : '' }}>
                        {{ $cate->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Giá bán (VNĐ) (*)</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Số lượng kho (*)</label>
                <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity) }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Hình ảnh sản phẩm</label>
            <!-- Hiển thị ảnh cũ nếu có -->
            @if($product->image)
                <div class="mb-2">
                    <p class="mb-1 text-muted">Ảnh hiện tại:</p>
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="height: 100px; object-fit: cover;" class="rounded border">
                </div>
            @endif
            <input type="file" name="image" class="form-control">
            <small class="text-danger">Chỉ chọn file mới nếu bạn muốn thay đổi ảnh hiện tại.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Mô tả chi tiết</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        <button class="btn btn-primary" type="submit">Cập Nhật Thay Đổi</button>
    </form>
</div>
