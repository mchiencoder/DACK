<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?> | Siêu Thị Nội Thất</title>
    <!-- Nhúng Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .sidebar { min-height: 100vh; background-color: #212529; color: #fff; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 10px 15px; display: block; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background-color: #0d6efd; color: #fff; border-radius: 5px; }
    </style>
</head>
<body class="bg-light">

    <div class="d-flex">
        <!-- Bắt đầu Sidebar (Thanh menu bên trái) -->
        <div class="sidebar p-3" style="width: 250px;">
            <h4 class="text-center text-white mb-4 fw-bold">ADMIN PANEL</h4>
            <hr class="border-secondary">

            <nav class="nav flex-column gap-2">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Bảng điều khiển
                </a>
                <a href="<?php echo e(route('admin.products.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>">
                    <i class="bi bi-box-seam me-2"></i> Quản lý Sản phẩm
                </a>

                <a href="<?php echo e(route('admin.categories.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>">
                    <i class="bi bi-tags me-2"></i> Quản lý Danh mục
                </a>

                <a href="<?php echo e(url('/')); ?>" class="nav-link text-warning mt-4" target="_blank">
                    <i class="bi bi-shop me-2"></i> Xem Trang chủ
                </a>
            </nav>
        </div>
        <!-- Kết thúc Sidebar -->

        <!-- Bắt đầu phần Nội dung chính (Bên phải) -->
        <div class="flex-grow-1">
            <!-- Thanh Header (Topbar) -->
            <nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm mb-4 px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-dark me-3"><i class="bi bi-shield-lock text-warning"></i> <?php echo e(Auth::user()->name); ?></span>

                        <a href="<?php echo e(route('profile.show')); ?>" class="btn btn-outline-primary btn-sm" title="Xem hồ sơ">
                            <i class="bi bi-person"></i>
                        </a>
                        <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-outline-secondary btn-sm" title="Cài đặt">
                            <i class="bi bi-gear"></i>
                        </a>

                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="ms-1">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i></button>
                        </form>
                </div>
            </nav>

            <!-- Khu vực thay đổi nội dung (Yield) -->
            <div class="container-fluid px-4 pb-5">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
        <!-- Kết thúc phần Nội dung chính -->
    </div>

    <!-- Nhúng JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\DACK\DACK\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>