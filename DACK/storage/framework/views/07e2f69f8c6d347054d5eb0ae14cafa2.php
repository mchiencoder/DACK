<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DACKFURNI | Siêu Thị Nội Thất Cao Cấp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; }
        .hero-banner { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=1200&q=80') center/cover; padding: 100px 0; color: white; text-align: center; margin-bottom: 40px; border-radius: 15px; }

        .category-scroll { display: flex; overflow-x: auto; gap: 1rem; padding-bottom: 10px; }
        .cat-btn { border-radius: 50px !important; padding: 10px 25px !important; font-weight: 600 !important; background-color: #f1f3f5; color: #495057; border: 1px solid #e9ecef; transition: all 0.3s; }
        .cat-btn.active { background-color: #0d6efd !important; color: white !important; border-color: #0d6efd !important; }

        .product-card { transition: all 0.3s; border-radius: 12px; background: #fff; overflow: hidden; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .product-image-wrap { height: 250px; overflow: hidden; position: relative; }
        .product-image-wrap img { width: 100%; height: 100%; object-fit: cover; }

        .filter-sidebar { background: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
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
                <ul class="navbar-nav align-items-center gap-3">
                    <li class="nav-item"><a class="nav-link active fw-bold" href="<?php echo e(url('/')); ?>">Trang chủ</a></li>
                    <li class="nav-item">
                        <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-outline-dark border-0 position-relative">
                            <i class="bi bi-cart3 fs-5"></i>
                            <?php if(session('cart')): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo e(count(session('cart'))); ?>

                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(Auth::user()->role === 'admin'): ?>
                            <li class="nav-item"><a class="btn btn-primary btn-sm rounded-pill px-4" href="<?php echo e(route('admin.dashboard')); ?>">Vào quản trị (Admin)</a></li>
                        <?php endif; ?>
                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle fw-bold text-primary" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> <?php echo e(Auth::user()->name); ?>

                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li><a class="dropdown-item py-2" href="<?php echo e(route('profile.show')); ?>"><i class="bi bi-person-badge me-2"></i> Xem hồ sơ</a></li>
                                <li><a class="dropdown-item py-2" href="<?php echo e(route('profile.edit')); ?>"><i class="bi bi-gear me-2"></i> Cài đặt</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item py-2 text-danger fw-bold"><i class="bi bi-box-arrow-right me-2"></i> Đăng xuất</button>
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

    <div class="container mt-4 mb-5">
        <div class="hero-banner shadow-sm">
            <h1 class="display-4 fw-bolder mb-3">Kiến Tạo Không Gian Sống</h1>
            <p class="lead">Khám phá bộ sưu tập nội thất cao cấp nhất.</p>
        </div>

        <!-- Thanh Danh mục -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="bg-white p-4 rounded-4 shadow-sm">
                    <h5 class="fw-bold mb-3"><i class="bi bi-grid-fill text-primary me-2"></i> Khám Phá Danh Mục</h5>
                    <div class="category-scroll">
                        <a href="<?php echo e(url('/')); ?>" class="btn cat-btn <?php echo e(!request('category_id') ? 'active' : ''); ?>">Tất cả sản phẩm</a>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(url('/?category_id=' . $cat->id)); ?>" class="btn cat-btn <?php echo e(request('category_id') == $cat->id ? 'active' : ''); ?>"><?php echo e($cat->name); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <h5 class="fw-bold mb-4 border-bottom pb-2"><i class="bi bi-funnel"></i> Lọc sản phẩm</h5>
                    <form action="<?php echo e(url('/')); ?>" method="GET">
                        <div class="mb-3">
                            <label class="small fw-bold">TÌM KIẾM</label>
                            <input type="text" class="form-control" name="search" value="<?php echo e(request('search')); ?>" placeholder="Tên sản phẩm...">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold">Áp dụng</button>
                            <a href="<?php echo e(url('/')); ?>" class="btn btn-light border">Xóa lọc</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Products -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold m-0 text-dark">Sản Phẩm Nổi Bật</h4>
                    <span class="text-muted small">Tìm thấy <?php echo e($products->total()); ?> sản phẩm</span>
                </div>
                <div class="row g-4">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="product-card h-100 d-flex flex-column">
                                <div class="product-image-wrap">
                                    <?php
                                        // Kiểm tra xem ảnh là link ngoài (có http) hay ảnh upload trong storage
                                        $imgSrc = $product->image;
                                        if ($product->image && !str_starts_with($product->image, 'http')) {
                                            $imgSrc = asset('storage/' . $product->image);
                                        }
                                        // Nếu không có ảnh thì lấy ảnh mẫu
                                        if (!$product->image) {
                                            $imgSrc = 'https://via.placeholder.com/400x300?text=No+Image';
                                        }
                                    ?>
                                    <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($product->name); ?>">
                                        <div class="position-absolute top-0 start-0 m-3 badge bg-dark text-white rounded-pill px-3 py-2" style="opacity: 0.85;">
                                        <?php echo e($product->category->name ?? 'Nội thất'); ?>

                                    </div>
                                </div>
                                <!-- PHẦN NÀY ĐANG BỊ MẤT -->
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-truncate"><?php echo e($product->name); ?></h6>
                                    <p class="text-danger fw-bold fs-5"><?php echo e(number_format($product->price, 0, ',', '.')); ?> đ</p>
                                    <form action="<?php echo e(route('cart.add')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                                            <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="mt-4"><?php echo e($products->links('pagination::bootstrap-5')); ?></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\DACK\DACK\resources\views/client/home.blade.php ENDPATH**/ ?>