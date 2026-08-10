<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán | Siêu Thị Nội Thất</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-primary" href="<?php echo e(url('/')); ?>">
                <i class="bi bi-house-door-fill text-warning"></i> DACK<span class="text-dark">FURNI</span>
            </a>
            <div class="collapse navbar-collapse justify-content-end">
                <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-outline-secondary fw-bold rounded-pill px-4">
                    <i class="bi bi-arrow-left"></i> Quay lại Giỏ hàng
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5 mb-5">

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h3 class="fw-bold mb-4 text-dark"><i class="bi bi-credit-card-2-front text-primary"></i> Xác nhận thanh toán</h3>

                <!-- Hiển thị báo lỗi từ Controller của nhóm trưởng -->
                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Thất bại!</strong> <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-muted">
                                    <tr>
                                        <th scope="col" class="ps-4 py-3">Sản phẩm</th>
                                        <th scope="col" class="py-3 text-center">Đơn giá</th>
                                        <th scope="col" class="text-center py-3">Số lượng</th>
                                        <th scope="col" class="text-end pe-4 py-3">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($cart) && is_array($cart)): ?>
                                        <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td class="ps-4 py-3 fw-bold text-dark"><?php echo e($item['name'] ?? 'Sản phẩm'); ?></td>
                                                <td class="py-3 text-center"><?php echo e(number_format($item['price'], 0, ',', '.')); ?> VNĐ</td>
                                                <td class="text-center py-3 fw-bold"><?php echo e($item['quantity']); ?></td>
                                                <td class="text-end pe-4 py-3 fw-bold text-danger">
                                                    <?php echo e(number_format((float)$item['price'] * (int)$item['quantity'], 0, ',', '.')); ?> VNĐ
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Phần Tổng tiền và Nút Xác nhận -->
                    <div class="card-footer bg-white p-4 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fs-5 text-muted">Số dư tài khoản hiện tại của bạn:</span>
                            <span class="fs-5 fw-bold text-success"><?php echo e(number_format(Auth::user()->balance ?? 0, 0, ',', '.')); ?> VNĐ</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fs-4 fw-bold">Tổng thanh toán:</span>
                            <span class="display-6 fw-bolder text-danger"><?php echo e(number_format($total ?? 0, 0, ',', '.')); ?> VNĐ</span>
                        </div>

                        <!-- Form gọi đến hàm process của nhóm trưởng -->
                        <form action="<?php echo e(route('checkout.process')); ?>" method="POST" class="text-end">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow">
                                <i class="bi bi-check-circle me-2"></i> THANH TOÁN NGAY
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\DACK\DACK\resources\views/checkout/index.blade.php ENDPATH**/ ?>