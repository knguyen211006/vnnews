<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-badge me-2 text-primary"></i>Thông tin cá nhân</h6>
            </div>
            <div class="card-body">
                <form action="<?php echo e(app_url('/dashboard/profile')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" value="PUT">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Họ và tên</label>
                        <input type="text" name="name" class="form-control" value="<?php echo e(isset($user['name']) ? $user['name'] : ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" class="form-control" value="<?php echo e(isset($user['email']) ? $user['email'] : ''); ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Giới thiệu bản thân (Bio)</label>
                        <textarea name="bio" rows="4" class="form-control"><?php echo e(isset($user['bio']) ? $user['bio'] : ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Lưu thay đổi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2 text-danger"></i>Đổi mật khẩu</h6>
            </div>
            <div class="card-body">
                <form action="<?php echo e(app_url('/dashboard/profile/password')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" value="PUT">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mật khẩu mới</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Xác nhận mật khẩu mới</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-key me-1"></i>Đổi mật khẩu
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
