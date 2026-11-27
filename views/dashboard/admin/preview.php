<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="<?php echo e(app_url('/dashboard/admin/moderation')); ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại hàng đợi
    </a>
    <div class="d-flex gap-2">
        <?php if ($post['status'] !== 'published'): ?>
            <form action="<?php echo e(app_url('/dashboard/admin/moderation/' . (int) $post['id'] . '/approve')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-check-lg me-1"></i>Duyệt &amp; Xuất bản</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="mb-2">
            <span class="badge bg-primary"><?php echo e(isset($post['category_name']) ? $post['category_name'] : ''); ?></span>
            <?php echo post_status_badge($post['status']); ?>
        </div>
        <h2 class="fw-bold mb-2"><?php echo e($post['title']); ?></h2>
        <p class="text-body-secondary small mb-3">Tác giả: <strong><?php echo e(isset($post['author_name']) ? $post['author_name'] : ''); ?></strong></p>
        <?php if (!empty($post['excerpt'])): ?>
            <p class="lead fs-6 text-body-secondary mb-3"><?php echo e($post['excerpt']); ?></p>
        <?php endif; ?>
        <img src="<?php echo e(post_thumbnail_url($post)); ?>" class="img-fluid rounded mb-4 w-100" style="max-height:400px;object-fit:cover;" alt="">
        <div class="article-content"><?php echo $post['content']; ?></div>
        <?php if (!empty($tags)): ?>
            <div class="mt-4 pt-3 border-top">
                <?php foreach ($tags as $t): ?>
                    <span class="badge bg-secondary me-1">#<?php echo e($t['name']); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
