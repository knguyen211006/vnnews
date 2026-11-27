<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body py-3"><h6 class="fw-bold mb-0">Cấp Tài khoản Tác giả / Người dùng</h6></div>
            <div class="card-body">
                <form action="<?php echo e(app_url('/dashboard/admin/users')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Họ và tên</label>
                        <input type="text" name="name" class="form-control form-control-sm" required placeholder="VD: Nguyễn Văn A">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Email đăng nhập</label>
                        <input type="email" name="email" class="form-control form-control-sm" required placeholder="author_moi@example.com">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Phân quyền (Vai trò)</label>
                        <select name="role" class="form-select form-select-sm">
                            <option value="author">Tác giả viết bài (Author - do Admin cấp)</option>
                            <option value="user">Người dùng đọc &amp; bình luận (User)</option>
                            <option value="admin">Quản trị viên (Admin)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mật khẩu cấp ban đầu</label>
                        <input type="text" name="password" class="form-control form-control-sm" value="password123" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-person-plus me-1"></i>Tạo &amp; Cấp tài khoản</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body py-3"><h6 class="fw-bold mb-0">Danh sách Tài khoản (<?php echo count($users); ?>)</h6></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="fw-semibold"><?php echo e($u['name']); ?></td>
                                <td><?php echo e($u['email']); ?></td>
                                <td>
                                    <?php
                                    $rBadge = $u['role'] === 'admin' ? 'bg-danger' : ($u['role'] === 'author' ? 'bg-info text-dark' : 'bg-secondary');
                                    ?>
                                    <span class="badge <?php echo $rBadge; ?>"><?php echo strtoupper(e($u['role'])); ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($u['is_active'])): ?>
                                        <span class="badge bg-success">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Đã khóa</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if ((int) $u['id'] !== Auth::id()): ?>
                                        <form action="<?php echo e(app_url('/dashboard/admin/users/' . (int) $u['id'] . '/toggle-active')); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="_method" value="PATCH">
                                            <button type="submit" class="btn btn-sm btn-outline-warning" title="Khóa / Mở khóa">
                                                <i class="bi bi-lock"></i>
                                            </button>
                                        </form>
                                        <form action="<?php echo e(app_url('/dashboard/admin/users/' . (int) $u['id'])); ?>" method="POST" class="d-inline" onsubmit="return confirm('Xóa tài khoản này?');">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
