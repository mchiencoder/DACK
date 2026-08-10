

<?php $__env->startSection('title', 'Quản lý Sản phẩm'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Phần Tiêu đề và Nút Thêm mới -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Danh sách Sản phẩm Nội thất</h3>
        <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Thêm Sản phẩm
        </a>
    </div>

    <!-- Thông báo -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <strong>Thành công!</strong> <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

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
                        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($product->id); ?></td>

                                <!-- Đoạn mã xử lý ảnh đã được nâng cấp -->
                                <td class="text-center">
                                    <?php if($product->image): ?>
                                        <?php
                                            $imgUrl = str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image);
                                        ?>
                                        <img src="<?php echo e($imgUrl); ?>" alt="<?php echo e($product->name); ?>" class="rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Chưa có ảnh</span>
                                    <?php endif; ?>
                                </td>

                                <td class="fw-bold text-dark"><?php echo e($product->name); ?></td>
                                <td><?php echo e($product->category->name ?? 'Không phân loại'); ?></td>
                                <td class="text-danger fw-bold"><?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="<?php echo e(route('admin.products.edit', $product->id)); ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                        <form action="<?php echo e(route('admin.products.destroy', $product->id)); ?>" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">Chưa có sản phẩm nào.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <?php if(method_exists($products, 'links')): ?>
            <?php echo e($products->links('pagination::bootstrap-5')); ?>

        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DACK\DACK\resources\views/admin/products/index.blade.php ENDPATH**/ ?>