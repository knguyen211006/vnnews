<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-chat-left-dots-fill me-2 text-primary"></i>Quản lý Bình luận Độc giả</h5>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="<?php echo e(app_url('/dashboard/admin/comments')); ?>" method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="search" name="q" class="form-control form-control-sm" placeholder="Tìm nội dung hoặc tên người bình luận..." value="<?php echo e(isset($filters['q']) ? $filters['q'] : ''); ?>">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="approved" <?php echo (isset($filters['status']) ? $filters['status'] : '') === 'approved' ? 'selected' : ''; ?>>Đã duyệt</option>
                    <option value="pending" <?php echo (isset($filters['status']) ? $filters['status'] : '') === 'pending' ? 'selected' : ''; ?>>Chờ duyệt</option>
                    <option value="spam" <?php echo (isset($filters['status']) ? $filters['status'] : '') === 'spam' ? 'selected' : ''; ?>>Spam</option>
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-sm btn-primary">Lọc bình luận</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Người gửi</th>
                    <th>Nội dung</th>
                    <th>Bài viết</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($comments)): ?>
                    <?php foreach ($comments as $c): ?>
                        <tr>
                            <td class="fw-semibold"><?php echo e((isset($c['user_name']) ? $c['user_name'] : (isset($c['author_name']) ? $c['author_name'] : 'Độc giả'))); ?></td>
                            <td><?php echo e(limit_text($c['content'], 90)); ?></td>
                            <td><?php echo e(limit_text((isset($c['post_title']) ? $c['post_title'] : ''), 45)); ?></td>
                            <td>
                                <span class="badge <?php echo $c['status'] === 'approved' ? 'bg-success' : ($c['status'] === 'spam' ? 'bg-danger' : 'bg-warning text-dark'); ?>">
                                    <?php echo e($c['status']); ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <form action="<?php echo e(app_url('/dashboard/admin/comments/' . (int) $c['id'] . '/status')); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="_method" value="PATCH">
                                    <input type="hidden" name="status" value="<?php echo $c['status'] === 'approved' ? 'spam' : 'approved'; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        <?php echo $c['status'] === 'approved' ? 'Đánh dấu Spam' : 'Duyệt'; ?>
                                    </button>
                                </form>
                                <form action="<?php echo e(app_url('/dashboard/admin/comments/' . (int) $c['id'])); ?>" method="POST" class="d-inline" onsubmit="return confirm('Xóa bình luận này?');">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Không có bình luận nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
