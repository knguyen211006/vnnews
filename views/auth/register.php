<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(isset($title) ? $title : 'Đăng ký Tác giả | VNNews CMS'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Be Vietnam Pro', sans-serif; }</style>
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="text-center mb-4">
                    <a href="<?php echo e(app_url('/')); ?>" class="text-decoration-none fs-3 fw-bold text-primary">
                        <i class="bi bi-newspaper me-1"></i>VNNews<span class="text-dark">CMS</span>
                    </a>
                    <p class="text-muted small mt-1 mb-0">Đăng ký tài khoản <strong>Người dùng (User)</strong> để bình luận bài viết</p>
                    <small class="text-secondary" style="font-size: 0.75rem;">(Lưu ý: Tài khoản Tác giả viết bài chỉ do Quản trị viên tạo và cấp)</small>
                </div>

                <?php include ROOT_PATH . '/views/components/alert-toast.php'; ?>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="<?php echo e(app_url('/dang-ky')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Họ và tên</label>
                                <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Mật khẩu (tối thiểu 6 ký tự)</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nhập lại mật khẩu</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary fw-semibold">
                                    <i class="bi bi-person-plus me-1"></i>Đăng ký Người dùng
                                </button>
                            </div>
                            <div class="text-center small">
                                Đã có tài khoản? <a href="<?php echo e(app_url('/dang-nhap')); ?>" class="text-decoration-none fw-semibold">Đăng nhập</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
