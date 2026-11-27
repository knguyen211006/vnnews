<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(isset($title) ? $title : 'Đăng nhập | VNNews CMS'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Be Vietnam Pro', sans-serif; }</style>
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <a href="<?php echo e(app_url('/')); ?>" class="text-decoration-none fs-3 fw-bold text-primary">
                        <i class="bi bi-newspaper me-1"></i>VNNews<span class="text-dark">CMS</span>
                    </a>
                    <p class="text-muted small mt-1">Đăng nhập hệ thống quản trị &amp; viết bài</p>
                </div>

                <?php include ROOT_PATH . '/views/components/alert-toast.php'; ?>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="<?php echo e(app_url('/dang-nhap')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" placeholder="admin@vnnews.vn" required autofocus>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label small fw-semibold">Mật khẩu</label>
                                    <a href="<?php echo e(app_url('/quen-mat-khau')); ?>" class="small text-decoration-none">Quên mật khẩu?</a>
                                </div>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary fw-semibold">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập
                                </button>
                            </div>
                            <div class="text-center small">
                                Chưa có tài khoản? <a href="<?php echo e(app_url('/dang-ky')); ?>" class="text-decoration-none fw-semibold">Đăng ký Người dùng</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 bg-white shadow-sm mt-3">
                    <div class="card-body p-3 small text-muted">
                        <div class="fw-semibold text-dark mb-1"><i class="bi bi-info-circle me-1 text-primary"></i>Tài khoản mẫu (3 phân quyền):</div>
                        <div>Admin: <code>admin@example.com</code> / <code>password123</code></div>
                        <div>Tác giả (do Admin cấp): <code>author@example.com</code> / <code>password123</code></div>
                        <div>Người dùng (User): <code>user@example.com</code> / <code>password123</code></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
