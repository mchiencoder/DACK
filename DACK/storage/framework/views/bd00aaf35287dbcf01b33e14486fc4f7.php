<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập | Siêu Thị Nội Thất</title>
    <!-- Nhúng Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-card { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .brand-logo { text-decoration: none; display: inline-block; transition: transform 0.3s; }
        .brand-logo:hover { transform: scale(1.05); }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">

                <!-- Logo -->
                <div class="text-center mb-4">
                    <a href="<?php echo e(url('/')); ?>" class="brand-logo">
                        <h2 class="fw-bold text-primary mb-0">
                            <i class="bi bi-house-door-fill text-warning"></i> DACK<span class="text-dark">FURNI</span>
                        </h2>
                    </a>
                </div>

                <!-- Form Đăng nhập -->
                <div class="card login-card p-4">
                    <div class="card-body">
                        <h4 class="fw-bold mb-4 text-center text-dark">Đăng nhập hệ thống</h4>

                        <!-- Xử lý hiển thị lỗi từ server -->
                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger p-2 text-center small">
                                Email hoặc mật khẩu không chính xác.
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?php echo e(route('login')); ?>">
                            <?php echo csrf_field(); ?>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold text-secondary">Email <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                                    <input id="email" class="form-control" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username" placeholder="Nhập email của bạn...">
                                </div>
                            </div>

                            <!-- Mật khẩu -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-bold text-secondary">Mật khẩu <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                                    <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="Nhập mật khẩu...">
                                </div>
                            </div>

                            <!-- Ghi nhớ & Quên MK -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                                    <label class="form-check-label text-muted small" for="remember_me">Ghi nhớ tôi</label>
                                </div>
                                <?php if(Route::has('password.request')): ?>
                                    <a class="text-decoration-none small text-primary fw-bold" href="<?php echo e(route('password.request')); ?>">Quên mật khẩu?</a>
                                <?php endif; ?>
                            </div>

                            <!-- Nhóm Nút bấm -->
                            <div class="d-grid gap-3">
                                <button type="submit" class="btn btn-primary fw-bold py-2 shadow-sm">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> ĐĂNG NHẬP
                                </button>

                                <div class="text-center text-muted small my-1">hoặc</div>

                                <!-- Nút Đăng ký được chèn ngay bên dưới form -->
                                <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-secondary fw-bold py-2">
                                    TẠO TÀI KHOẢN MỚI
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="<?php echo e(url('/')); ?>" class="text-muted text-decoration-none small">
                        <i class="bi bi-arrow-left"></i> Quay lại cửa hàng
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\DACK\DACK\resources\views/auth/login.blade.php ENDPATH**/ ?>