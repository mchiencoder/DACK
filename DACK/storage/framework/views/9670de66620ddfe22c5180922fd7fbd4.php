<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ của tôi | Siêu Thị Nội Thất</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body>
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
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <h3 class="fw-bold mb-4 text-dark text-center"><i class="bi bi-person-bounding-box text-primary"></i> Thông tin tài khoản</h3>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="bg-primary p-4 text-center text-white">
                        <i class="bi bi-person-circle" style="font-size: 5rem;"></i>
                        <h3 class="fw-bold mt-2 mb-0"><?php echo e($user->name); ?></h3>
                        <span class="badge bg-warning text-dark mt-2 px-3 py-2 rounded-pill text-uppercase"><?php echo e($user->role ?? 'Khách hàng'); ?></span>
                    </div>

                    <div class="card-body p-4">
                        <ul class="list-group list-group-flush text-muted fs-5">
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span><i class="bi bi-envelope-fill me-2 text-primary"></i> Email:</span>
                                <strong class="text-dark"><?php echo e($user->email); ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span><i class="bi bi-wallet2 me-2 text-success"></i> Số dư ví:</span>
                                <strong class="text-danger"><?php echo e(number_format($user->balance ?? 0, 0, ',', '.')); ?> VNĐ</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span><i class="bi bi-calendar-check-fill me-2 text-secondary"></i> Ngày tham gia:</span>
                                <strong class="text-dark"><?php echo e($user->created_at->format('d/m/Y')); ?></strong>
                            </li>
                        </ul>

                        <div class="mt-4 text-center">
                            <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-primary fw-bold px-5 py-2 rounded-pill shadow-sm">
                                <i class="bi bi-gear-fill me-1"></i> Chuyển đến Cài đặt
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\DACK\DACK\resources\views/profile/show.blade.php ENDPATH**/ ?>