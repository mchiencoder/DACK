<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cài đặt tài khoản | Siêu Thị Nội Thất</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body>

    <!-- Navbar đơn giản để quay lại -->
    <nav class="navbar navbar-light bg-white shadow-sm py-3 mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-primary" href="<?php echo e(Auth::user()->role === 'admin' ? route('admin.dashboard') : url('/')); ?>">
                <i class="bi bi-house-door-fill text-warning"></i> DACK<span class="text-dark">FURNI</span>
            </a>
            <a href="<?php echo e(Auth::user()->role === 'admin' ? route('admin.dashboard') : url('/')); ?>" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <h2 class="fw-bold mb-4 text-dark"><i class="bi bi-gear-fill text-primary"></i> Cài đặt tài khoản</h2>
        <div class="row g-4">
            <!-- Cột 1: Cập nhật thông tin cơ bản -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold border-bottom pb-2 mb-4">Thông tin cá nhân</h5>

                        <?php if(session('status') === 'profile-updated'): ?>
                            <div class="alert alert-success py-2">Cập nhật thông tin thành công!</div>
                        <?php endif; ?>

                        <form method="post" action="<?php echo e(route('profile.update')); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('patch'); ?>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary">Họ và tên</label>
                                <input type="text" class="form-control" name="name" value="<?php echo e(old('name', $user->name)); ?>" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary">Email</label>
                                <input type="email" class="form-control" name="email" value="<?php echo e(old('email', $user->email)); ?>" required>
                            </div>

                            <button type="submit" class="btn btn-primary fw-bold px-4">Lưu thông tin</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Cột 2: Cập nhật Mật khẩu -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold border-bottom pb-2 mb-4">Đổi mật khẩu</h5>

                        <?php if(session('status') === 'password-updated'): ?>
                            <div class="alert alert-success py-2">Đổi mật khẩu thành công!</div>
                        <?php endif; ?>

                        <form method="post" action="<?php echo e(route('password.update')); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('put'); ?>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary">Mật khẩu hiện tại</label>
                                <input type="password" class="form-control" name="current_password" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary">Mật khẩu mới</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary">Xác nhận mật khẩu mới</label>
                                <input type="password" class="form-control" name="password_confirmation" required>
                            </div>

                            <button type="submit" class="btn btn-warning fw-bold px-4 text-dark">Cập nhật mật khẩu</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\DACK\DACK\resources\views/profile/edit.blade.php ENDPATH**/ ?>