<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?php echo e(app_url('/')); ?>">Trang chủ</a></li>
        <li class="breadcrumb-item active"><?php echo e($category['name']); ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4 bg-primary text-white">
            <div class="card-body p-4">
                <h2 class="fw-bold mb-1"><i class="bi bi-folder2-open me-2"></i><?php echo e($category['name']); ?></h2>
                <?php if (!empty($category['description'])): ?>
                    <p class="mb-0 opacity-75 small"><?php echo e($category['description']); ?></p>
                <?php endif; ?>
                <?php if (!empty($children)): ?>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <?php foreach ($children as $ch): ?>
                            <a href="<?php echo e(app_url('/chuyen-muc/' . $ch['slug'])); ?>" class="btn btn-sm btn-light rounded-pill">
                                <?php echo e($ch['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($posts)): ?>
            <div class="d-flex flex-column gap-3 mb-4">
                <?php foreach ($posts as $postItem): ?>
                    <?php include ROOT_PATH . '/views/components/post-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <?php if ((isset($pagination['last_page']) ? $pagination['last_page'] : 1) > 1): ?>
                <nav aria-label="Phân trang">
                    <ul class="pagination justify-content-center">
                        <?php for ($p = 1; $p <= (int) $pagination['last_page']; $p++): ?>
                            <li class="page-item <?php echo $p === (int) $pagination['current_page'] ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo e(app_url('/chuyen-muc/' . $category['slug'] . '?page=' . $p)); ?>"><?php echo $p; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info">Chuyên mục này hiện chưa có bài viết nào.</div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <?php include ROOT_PATH . '/views/components/sidebar.php'; ?>
    </div>
</div>
