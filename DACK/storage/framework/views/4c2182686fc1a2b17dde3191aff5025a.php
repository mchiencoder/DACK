<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký | Siêu Thị Nội Thất</title>
    <!-- Nhúng Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .register-card { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .brand-logo { text-decoration: none; display: inline-block; transition: transform 0.3s; }
        .brand-logo:hover { transform: scale(1.05); }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="container mt-4 mb-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <!-- Logo -->
                <div class="text-center mb-4">
                    <a href="<?php echo e(url('/')); ?>" class="brand-logo">
                        <h2 class="fw-bold text-primary mb-0">
                            <i class="bi bi-house-door-fill text-warning"></i> DACK<span class="text-dark">FURNI</span>
                        </h2>
                    </a>
                </div>

                <!-- Form Đăng ký -->
                <div class="card register-card p-4">
                    <div class="card-body">
                        <h4 class="fw-bold mb-4 text-center text-dark">Tạo tài khoản mới</h4>

                        <form method="POST" action="<?php echo e(route('register')); ?>">
                            <?php echo csrf_field(); ?>

                            <!-- Họ và tên -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold text-secondary">Họ và tên <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                                    <input id="name" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="text" name="name" value="<?php echo e(old('name')); ?>" required autofocus placeholder="VD: Nguyễn Văn A">
                                </div>
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold text-secondary">Email <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                                    <input id="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="email" name="email" value="<?php echo e(old('email')); ?>" required placeholder="Nhập email của bạn...">
                                </div>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Mật khẩu -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-bold text-secondary">Mật khẩu <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                                    <input id="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="password" name="password" required placeholder="Tạo mật khẩu (Ít nhất 8 ký tự)...">
                                </div>
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Xác nhận Mật khẩu -->
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-bold text-secondary">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-check-circle"></i></span>
                                    <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required placeholder="Nhập lại mật khẩu trên...">
                                </div>
                            </div>

                            <!-- Nút Đăng ký -->
                            <div class="d-grid gap-3">
                                <button type="submit" class="btn btn-primary fw-bold py-2 shadow-sm">
                                    <i class="bi bi-person-plus-fill me-1"></i> ĐĂNG KÝ TÀI KHOẢN
                                </button>

                                <div class="text-center mt-2">
                                    <span class="text-muted small">Đã có tài khoản?</span>
                                    <a href="<?php echo e(route('login')); ?>" class="text-decoration-none fw-bold">Đăng nhập ngay</a>
                                </div>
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
<?php /**PATH C:\xampp\htdocs\DACK\DACK\resources\views/auth/register.blade.php ENDPATH**/ ?>