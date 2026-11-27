<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-check2-square me-2 text-primary"></i>Kiểm duyệt &amp; Xuất bản Bài viết</h5>
</div>

<ul class="nav nav-pills mb-3 gap-2">
    <li class="nav-item">
        <a class="nav-link <?php echo $currentStatus === 'pending' ? 'active' : ''; ?>" href="<?php echo e(app_url('/dashboard/admin/moderation?status=pending')); ?>">
            Chờ duyệt <span class="badge bg-danger ms-1"><?php echo (int) (isset($counts['pending']) ? $counts['pending'] : 0); ?></span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $currentStatus === 'published' ? 'active' : ''; ?>" href="<?php echo e(app_url('/dashboard/admin/moderation?status=published')); ?>">
            Đã xuất bản <span class="badge bg-success ms-1"><?php echo (int) (isset($counts['published']) ? $counts['published'] : 0); ?></span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $currentStatus === 'rejected' ? 'active' : ''; ?>" href="<?php echo e(app_url('/dashboard/admin/moderation?status=rejected')); ?>">
            Đã từ chối <span class="badge bg-secondary ms-1"><?php echo (int) (isset($counts['rejected']) ? $counts['rejected'] : 0); ?></span>
        </a>
    </li>
</ul>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Tiêu đề</th>
                    <th>Tác giả</th>
                    <th>Chuyên mục</th>
                    <th>Trạng thái</th>
                    <th>Ngày cập nhật</th>
                    <th class="text-end" style="width: 240px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $p): ?>
                        <tr>
                            <td class="fw-semibold"><?php echo e($p['title']); ?></td>
                            <td><?php echo e(isset($p['author_name']) ? $p['author_name'] : ''); ?></td>
                            <td><?php echo e(isset($p['category_name']) ? $p['category_name'] : ''); ?></td>
                            <td><?php echo post_status_badge($p['status']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime((string) $p['updated_at'])); ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?php echo e(app_url('/dashboard/admin/moderation/' . (int) $p['id'] . '/preview')); ?>" class="btn btn-sm btn-outline-info" title="Xem trước">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if ($p['status'] !== 'published'): ?>
                                        <form action="<?php echo e(app_url('/dashboard/admin/moderation/' . (int) $p['id'] . '/approve')); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm btn-success" title="Duyệt & Xuất bản">
                                                <i class="bi bi-check-lg"></i> Duyệt
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form action="<?php echo e(app_url('/dashboard/admin/posts/' . (int) $p['id'] . '/unpublish')); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm btn-warning" title="Gỡ bài xuống nháp">Gỡ bài</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($p['status'] === 'pending'): ?>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo (int) $p['id']; ?>">
                                            Từ chối
                                        </button>
                                    <?php endif; ?>
                                </div>

                                <?php if ($p['status'] === 'pending'): ?>
                                    <div class="modal fade text-start" id="rejectModal<?php echo (int) $p['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="<?php echo e(app_url('/dashboard/admin/moderation/' . (int) $p['id'] . '/reject')); ?>" method="POST" class="modal-content">
                                                <?php echo csrf_field(); ?>
                                                <div class="modal-header">
                                                    <h6 class="modal-title fw-bold">Từ chối bài viết</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <label class="form-label small fw-semibold">Lý do từ chối</label>
                                                    <textarea name="reject_reason" rows="3" class="form-control" required placeholder="Nhập lý do để tác giả chỉnh sửa..."></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                    <button type="submit" class="btn btn-sm btn-danger">Xác nhận từ chối</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Không có bài viết nào trong mục này.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
