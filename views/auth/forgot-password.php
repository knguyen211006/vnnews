<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(isset($title) ? $title : 'Quên mật khẩu | VNNews CMS'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Be Vietnam Pro', sans-serif; }</style>
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <a href="<?php echo e(app_url('/')); ?>" class="text-decoration-none fs-3 fw-bold text-primary">VNNews<span class="text-dark">CMS</span></a>
                    <p class="text-muted small mt-1">Khôi phục mật khẩu</p>
                </div>

                <?php include ROOT_PATH . '/views/components/alert-toast.php'; ?>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="<?php echo e(app_url('/quen-mat-khau')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nhập email tài khoản</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary fw-semibold">Tạo liên kết đặt lại mật khẩu</button>
                            </div>
                            <div class="text-center small">
                                <a href="<?php echo e(app_url('/dang-nhap')); ?>" class="text-decoration-none">Quay lại đăng nhập</a>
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
