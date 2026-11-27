<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?php echo e(app_url('/')); ?>">Trang chủ</a></li>
        <li class="breadcrumb-item active">Thẻ #<?php echo e($tag['name']); ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-1 text-primary"><i class="bi bi-hash me-1"></i><?php echo e($tag['name']); ?></h3>
                <p class="text-body-secondary small mb-0">Tìm thấy <?php echo (int) (isset($pagination['total']) ? $pagination['total'] : count($posts)); ?> bài viết gắn thẻ này.</p>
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
                                <a class="page-link" href="<?php echo e(app_url('/tag/' . $tag['slug'] . '?page=' . $p)); ?>"><?php echo $p; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info">Chưa có bài viết nào gắn thẻ này.</div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <?php include ROOT_PATH . '/views/components/sidebar.php'; ?>
    </div>
</div>
