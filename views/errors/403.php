<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Không có quyền truy cập | VNNews CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Be Vietnam Pro', sans-serif; }</style>
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="text-center p-4">
        <h1 class="display-1 fw-bold text-danger">403</h1>
        <h4 class="fw-bold mb-3">Bạn không có quyền truy cập trang này</h4>
        <p class="text-muted mb-4"><?php echo e((isset($message) ? $message : (isset($errorMessage) ? $errorMessage : 'Vui lòng liên hệ Quản trị viên nếu bạn cần cấp quyền truy cập.'))); ?></p>
        <a href="<?php echo e(app_url('/')); ?>" class="btn btn-primary fw-semibold"><i class="bi bi-house-door me-1"></i>Về trang chủ</a>
    </div>
</body>
</html>
