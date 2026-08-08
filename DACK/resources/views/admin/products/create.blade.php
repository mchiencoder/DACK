<div class="container mt-4">
    <h2>Thêm Nội Thất Mới</h2>
    <!-- Bắt buộc có enctype để upload ảnh -->
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Tên Sản Phẩm (VD: Ghế Sofa Da thật)</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Danh mục</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $cate)
                    <option value="{{ $cate->id }}">{{ $cate->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Giá bán (VNĐ)</label>
                <input type="number" name="price" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Số lượng kho</label>
                <input type="number" name="quantity" class="form-control" value="0">
            </div>
        </div>

        <div class="mb-3">
            <label>Hình ảnh sản phẩm</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label>Mô tả chi tiết</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <button class="btn btn-success" type="submit">Lưu Sản Phẩm</button>
    </form>
</div>
