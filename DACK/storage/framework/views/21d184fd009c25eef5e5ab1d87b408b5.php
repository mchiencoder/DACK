

<?php $__env->startSection('title', 'Bảng điều khiển'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold text-dark">Bảng Điều Khiển</h3>
            <p class="text-muted">Chào mừng bạn quay lại! Dưới đây là tổng quan về hệ thống siêu thị nội thất của bạn.</p>
        </div>
    </div>

    <!-- Cụm Thẻ Thống Kê -->
    <div class="row g-4 mb-4">
        <!-- Thẻ 1 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white h-100 rounded-3">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase fw-bold text-white-50 mb-2">Tổng Sản Phẩm</h6>
                        <h2 class="fw-bold mb-0">--</h2>
                    </div>
                    <div class="fs-1 text-white-50">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thẻ 2 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white h-100 rounded-3">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase fw-bold text-white-50 mb-2">Đơn Hàng Mới</h6>
                        <h2 class="fw-bold mb-0">--</h2>
                    </div>
                    <div class="fs-1 text-white-50">
                        <i class="bi bi-cart-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thẻ 3 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-dark h-100 rounded-3">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase fw-bold text-black-50 mb-2">Tổng Doanh Thu</h6>
                        <h2 class="fw-bold mb-0">--</h2>
                    </div>
                    <div class="fs-1 text-black-50">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Khu vực mở rộng sau này (VD: Biểu đồ) -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 text-center text-muted py-5">
                    <i class="bi bi-bar-chart-line fs-1 d-block mb-3 text-secondary"></i>
                    <h5>Khu vực Biểu đồ thống kê</h5>
                    <p>Bạn có thể lập trình để tích hợp biểu đồ doanh thu vào khu vực này trong tương lai.</p>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DACK\DACK\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>