<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h5 class="fw-bold mb-0"><?php echo e(isset($title) ? $title : 'Bài viết'); ?></h5>
    <a href="<?php echo e(app_url('/dashboard/posts/create')); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Viết bài mới
    </a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="<?php echo e(app_url('/dashboard/posts')); ?>" method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="search" name="q" class="form-control form-control-sm" placeholder="Tìm theo tiêu đề..." value="<?php echo e(isset($filters['q']) ? $filters['q'] : ''); ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="draft" <?php echo (isset($filters['status']) ? $filters['status'] : '') === 'draft' ? 'selected' : ''; ?>>Bản nháp</option>
                    <option value="pending" <?php echo (isset($filters['status']) ? $filters['status'] : '') === 'pending' ? 'selected' : ''; ?>>Chờ duyệt</option>
                    <option value="published" <?php echo (isset($filters['status']) ? $filters['status'] : '') === 'published' ? 'selected' : ''; ?>>Đã xuất bản</option>
                    <option value="rejected" <?php echo (isset($filters['status']) ? $filters['status'] : '') === 'rejected' ? 'selected' : ''; ?>>Từ chối</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">-- Tất cả chuyên mục --</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?php echo (int) $c['id']; ?>" <?php echo ((string) (isset($filters['category_id']) ? $filters['category_id'] : '') === (string) $c['id']) ? 'selected' : ''; ?>>
                            <?php echo e($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i>Lọc</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width:70px;">Ảnh</th>
                    <th>Tiêu đề</th>
                    <th>Chuyên mục</th>
                    <th>Tác giả</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Lượt xem</th>
                    <th class="text-end" style="width:190px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $p): ?>
                        <tr>
                            <td>
                                <img src="<?php echo e(post_thumbnail_url($p)); ?>" alt="" class="rounded" style="width:56px;height:40px;object-fit:cover;">
                            </td>
                            <td>
                                <div class="fw-semibold"><?php echo e($p['title']); ?></div>
                                <?php if ($p['status'] === 'rejected' && !empty($p['reject_reason'])): ?>
                                    <div class="text-danger" style="font-size:0.75rem;">Lý do: <?php echo e($p['reject_reason']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e(isset($p['category_name']) ? $p['category_name'] : ''); ?></td>
                            <td><?php echo e(isset($p['author_name']) ? $p['author_name'] : ''); ?></td>
                            <td><?php echo post_status_badge($p['status']); ?></td>
                            <td class="text-end"><?php echo number_format((int) (isset($p['views']) ? $p['views'] : 0)); ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?php echo e(app_url('/dashboard/posts/' . (int) $p['id'] . '/edit')); ?>" class="btn btn-sm btn-outline-primary" title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if (in_array($p['status'], array('draft', 'rejected'), true)): ?>
                                        <form action="<?php echo e(app_url('/dashboard/posts/' . (int) $p['id'] . '/submit')); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Gửi duyệt">
                                                <i class="bi bi-send"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form action="<?php echo e(app_url('/dashboard/posts/' . (int) $p['id'])); ?>" method="POST" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa bài viết này?');">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Không tìm thấy bài viết nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
