<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Truy cập bị từ chối | Siêu Thị Nội Thất</title>
    <!-- Nhúng Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
    </style>
</head>
<body class="d-flex flex-column vh-100">

    <!-- Thanh Navbar đơn giản -->
    <nav class="navbar navbar-light bg-white shadow-sm py-3">
        <div class="container justify-content-center">
            <a class="navbar-brand fw-bold fs-3 text-primary m-0" href="<?php echo e(url('/')); ?>">
                <i class="bi bi-house-door-fill text-warning"></i> DACK<span class="text-dark">FURNI</span>
            </a>
        </div>
    </nav>

    <!-- Khu vực hiển thị thông báo lỗi 403 -->
    <div class="container d-flex flex-grow-1 align-items-center justify-content-center">
        <div class="text-center p-5 bg-white shadow-sm rounded-4 border-0" style="max-width: 600px;">
            <div class="mb-4">
                <i class="bi bi-shield-lock-fill text-danger" style="font-size: 6rem;"></i>
            </div>
            <h2 class="fw-bold text-dark mb-3">Truy cập bị từ chối!</h2>
            <p class="text-muted fs-5 mb-4">
                <?php echo e($exception->getMessage() ?: 'Bạn không có quyền truy cập vào khu vực Quản trị. Vui lòng quay lại hoặc đăng nhập bằng tài khoản có thẩm quyền.'); ?>

            </p>
            <a href="<?php echo e(url('/')); ?>" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
                <i class="bi bi-arrow-left me-2"></i> Trở về Trang chủ
            </a>
        </div>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\DACK\DACK\resources\views/errors/403.blade.php ENDPATH**/ ?>