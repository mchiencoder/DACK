<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu | Siêu Thị Nội Thất</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4 text-center">

                <a href="{{ url('/') }}" class="text-decoration-none d-inline-block mb-4">
                    <h2 class="fw-bold text-primary mb-0">
                        <i class="bi bi-house-door-fill text-warning"></i> DACK<span class="text-dark">FURNI</span>
                    </h2>
                </a>

                <div class="card border-0 shadow-sm rounded-3 text-start p-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Quên mật khẩu?</h5>
                        <p class="text-muted small mb-4">
                            Đừng lo lắng! Hãy nhập địa chỉ email của bạn, chúng tôi sẽ gửi cho bạn một liên kết để đặt lại mật khẩu mới.
                        </p>

                        <!-- Thông báo gửi link thành công -->
                        @if (session('status'))
                            <div class="alert alert-success small py-2 text-center">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold text-secondary">Email của bạn</label>
                                <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                                GỬI LIÊN KẾT ĐẶT LẠI
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('login') }}" class="text-muted text-decoration-none small">
                        <i class="bi bi-arrow-left"></i> Quay lại Đăng nhập
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
