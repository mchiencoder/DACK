<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng | Siêu Thị Nội Thất</title>
    <!-- Nhúng Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
        .table-cart th { font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px; }
    </style>
</head>
<body>

    <!-- Navbar (Thanh điều hướng giống trang chủ) -->
    <!-- Navbar (Thanh điều hướng giống trang chủ) -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-primary" href="<?php echo e(url('/')); ?>">
                <i class="bi bi-house-door-fill text-warning"></i> DACK<span class="text-dark">FURNI</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-3">
                    <li class="nav-item"><a class="nav-link fw-bold" href="<?php echo e(url('/')); ?>">Trang chủ</a></li>

                    <!-- Nút Giỏ hàng -->
                    <li class="nav-item">
                        <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-dark position-relative border-0">
                            <i class="bi bi-cart3 fs-5"></i>
                            <?php if(session('cart')): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo e(count(session('cart'))); ?>

                                </span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <!-- Phân quyền hiển thị nút Đăng nhập / Admin / Menu Dropdown -->
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(Auth::user()->role === 'admin'): ?>
                            <li class="nav-item"><a class="btn btn-primary btn-sm rounded-pill px-4" href="<?php echo e(route('admin.dashboard')); ?>">Vào quản trị (Admin)</a></li>
                        <?php endif; ?>

                        <!-- Menu Dropdown của User/Admin -->
                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle fw-bold text-primary" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i> <?php echo e(Auth::user()->name); ?>

                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="userDropdown">
                                <li>
                                    <a class="dropdown-item py-2" href="<?php echo e(route('profile.show')); ?>">
                                        <i class="bi bi-person-badge me-2 text-primary"></i> Xem hồ sơ
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="<?php echo e(route('profile.edit')); ?>">
                                        <i class="bi bi-gear me-2 text-secondary"></i> Cài đặt tài khoản
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <!-- Form Đăng xuất -->
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item py-2 text-danger fw-bold">
                                            <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="btn btn-outline-primary rounded-pill px-4" href="<?php echo e(route('login')); ?>">Đăng nhập</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Nội dung chính Giỏ hàng -->
    <div class="container mt-5 mb-5">
        <h3 class="fw-bold mb-4 text-dark"><i class="bi bi-cart-check text-primary"></i> Giỏ Hàng Của Bạn</h3>

        <!-- Hiển thị thông báo (nếu có) -->
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if(session('cart') && count(session('cart')) > 0): ?>
            <div class="row g-4">
                <!-- Cột Danh sách sản phẩm (Bên trái) -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 table-cart">
                                    <thead class="bg-light text-muted">
                                        <tr>
                                            <th scope="col" class="ps-4 py-3">Sản phẩm</th>
                                            <th scope="col" class="py-3">Đơn giá</th>
                                            <th scope="col" class="text-center py-3" style="width: 120px;">Số lượng</th>
                                            <th scope="col" class="text-end py-3">Thành tiền</th>
                                            <th scope="col" class="pe-4 py-3"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $total = 0; ?>
                                        <?php $__currentLoopData = session('cart'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $details): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                // Tính thành tiền từng món
                                                $subtotal = $details['price'] * $details['quantity'];
                                                $total += $subtotal;

                                                // Xử lý logic hiển thị ảnh mượt mà giống trang chủ
                                                $imgUrl = 'https://via.placeholder.com/80';
                                                if(isset($details['image']) && $details['image']) {
                                                    $imgUrl = str_starts_with($details['image'], 'http') ? $details['image'] : asset('storage/' . $details['image']);
                                                }
                                            ?>
                                            <tr>
                                                <td class="ps-4 py-3">
                                                    <div class="d-flex align-items-center">
                                                        <img src="<?php echo e($imgUrl); ?>" alt="<?php echo e($details['name']); ?>" class="rounded shadow-sm me-3" style="width: 70px; height: 70px; object-fit: cover;">
                                                        <span class="fw-bold text-dark fs-6"><?php echo e($details['name']); ?></span>
                                                    </div>
                                                </td>
                                                <td class="py-3"><?php echo e(number_format($details['price'], 0, ',', '.')); ?> đ</td>

                                                <!-- Form cập nhật số lượng -->
                                                <td class="py-3">
                                                    <form action="<?php echo e(route('cart.update')); ?>" method="POST">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" name="id" value="<?php echo e($id); ?>">
                                                        <input type="number" name="quantity" value="<?php echo e($details['quantity']); ?>" class="form-control form-control-sm text-center fw-bold" min="1" onchange="this.form.submit()">
                                                    </form>
                                                </td>

                                                <td class="text-end fw-bold text-danger py-3"><?php echo e(number_format($subtotal, 0, ',', '.')); ?> đ</td>

                                                <!-- Form xóa sản phẩm khỏi giỏ -->
                                                <td class="text-end pe-4 py-3">
                                                    <form action="<?php echo e(route('cart.remove')); ?>" method="POST">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" name="id" value="<?php echo e($id); ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Xóa khỏi giỏ hàng">
                                                            <i class="bi bi-x-lg"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="<?php echo e(url('/')); ?>" class="btn btn-light border fw-bold text-secondary">
                            <i class="bi bi-arrow-left"></i> Tiếp tục mua sắm
                        </a>
                    </div>
                </div>

                <!-- Cột Tóm tắt thanh toán (Bên phải) -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 rounded-3 position-sticky" style="top: 100px;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4 border-bottom pb-3">Tóm tắt đơn hàng</h5>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Tạm tính:</span>
                                <span class="fw-bold"><?php echo e(number_format($total, 0, ',', '.')); ?> đ</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Phí giao hàng:</span>
                                <span class="text-success fw-bold">Miễn phí</span>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-between mb-4 align-items-center">
                                <span class="fw-bold fs-5">Tổng cộng:</span>
                                <span class="fw-bolder fs-4 text-danger"><?php echo e(number_format($total, 0, ',', '.')); ?> đ</span>
                            </div>

                            <a href="<?php echo e(route('checkout.index')); ?>" class="btn btn-primary w-100 py-3 fw-bold rounded-pill text-uppercase">
                                Tiến Hành Thanh Toán <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Giao diện khi giỏ hàng trống -->
            <div class="text-center py-5 bg-white rounded-3 shadow-sm border-0 mt-4">
                <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" alt="Giỏ hàng trống" style="width: 150px; opacity: 0.6;" class="mb-4">
                <h4 class="fw-bold text-dark">Giỏ hàng của bạn đang trống</h4>
                <p class="text-muted mb-4">Có vẻ như bạn chưa thêm sản phẩm nào vào giỏ hàng.</p>
                <a href="<?php echo e(url('/')); ?>" class="btn btn-primary px-5 py-2 fw-bold rounded-pill">
                    Quay lại Cửa hàng
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Nhúng Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\DACK\DACK\resources\views/client/cart.blade.php ENDPATH**/ ?>