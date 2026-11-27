<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-body py-3"><h6 class="fw-bold mb-0">Thêm Thẻ (Tag) mới</h6></div>
            <div class="card-body">
                <form action="<?php echo e(app_url('/dashboard/admin/tags')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tên thẻ</label>
                        <input type="text" name="name" class="form-control" required placeholder="VD: Trí tuệ nhân tạo">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Thêm thẻ</button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body py-3"><h6 class="fw-bold mb-0">Gộp Thẻ trùng</h6></div>
            <div class="card-body">
                <form action="<?php echo e(app_url('/dashboard/admin/tags/merge')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Thẻ nguồn (sẽ bị xóa)</label>
                        <select name="source_tag_id" class="form-select form-select-sm" required>
                            <?php foreach ($tags as $t): ?>
                                <option value="<?php echo (int) $t['id']; ?>">#<?php echo e($t['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Gộp vào thẻ đích</label>
                        <select name="target_tag_id" class="form-select form-select-sm" required>
                            <?php foreach ($tags as $t): ?>
                                <option value="<?php echo (int) $t['id']; ?>">#<?php echo e($t['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 btn-sm">Gộp thẻ</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body py-3"><h6 class="fw-bold mb-0">Danh sách Thẻ (<?php echo count($tags); ?>)</h6></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Tên thẻ</th>
                            <th>Slug</th>
                            <th>Số bài viết</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tags as $t): ?>
                            <tr>
                                <td class="fw-semibold">#<?php echo e($t['name']); ?></td>
                                <td><code><?php echo e($t['slug']); ?></code></td>
                                <td><?php echo (int) (isset($t['posts_count']) ? $t['posts_count'] : 0); ?></td>
                                <td class="text-end">
                                    <form action="<?php echo e(app_url('/dashboard/admin/tags/' . (int) $t['id'])); ?>" method="POST" class="d-inline" onsubmit="return confirm('Xóa thẻ này?');">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
