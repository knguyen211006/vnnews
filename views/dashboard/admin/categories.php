<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body py-3"><h6 class="fw-bold mb-0">Thêm Chuyên mục mới</h6></div>
            <div class="card-body">
                <form action="<?php echo e(app_url('/dashboard/admin/categories')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tên chuyên mục <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Chuyên mục cha</label>
                        <select name="parent_id" class="form-select">
                            <option value="">-- Không có (Cấp 1) --</option>
                            <?php foreach ($parents as $pr): ?>
                                <option value="<?php echo (int) $pr['id']; ?>"><?php echo e($pr['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mô tả</label>
                        <textarea name="description" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Thứ tự hiển thị</label>
                        <input type="number" name="sort_order" class="form-control" value="0">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Thêm chuyên mục</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body py-3"><h6 class="fw-bold mb-0">Danh sách Chuyên mục</h6></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Tên</th>
                            <th>Slug</th>
                            <th>Cha</th>
                            <th>Số bài</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td class="fw-semibold"><?php echo e($cat['name']); ?></td>
                                <td><code><?php echo e($cat['slug']); ?></code></td>
                                <td><?php echo e(isset($cat['parent_name']) ? $cat['parent_name'] : '-'); ?></td>
                                <td><span class="badge bg-primary bg-opacity-10 text-primary"><?php echo (int) (isset($cat['posts_count']) ? $cat['posts_count'] : 0); ?></span></td>
                                <td class="text-end">
                                    <form action="<?php echo e(app_url('/dashboard/admin/categories/' . (int) $cat['id'])); ?>" method="POST" class="d-inline" onsubmit="return confirm('Xóa chuyên mục này?');">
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
