<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?php echo e(app_url('/')); ?>">Trang chủ</a></li>
        <li class="breadcrumb-item active">Tác giả: <?php echo e($author['name']); ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold fs-4 flex-shrink-0" style="width: 64px; height: 64px;">
                    <?php echo e(user_initials($author['name'])); ?>
                </span>
                <div>
                    <h3 class="fw-bold mb-1"><?php echo e($author['name']); ?></h3>
                    <span class="badge bg-info text-dark mb-2"><?php echo strtoupper(e($author['role'])); ?></span>
                    <?php if (!empty($author['bio'])): ?>
                        <p class="text-body-secondary small mb-0"><?php echo e($author['bio']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-3">Bài viết của <?php echo e($author['name']); ?> (<?php echo (int) (isset($pagination['total']) ? $pagination['total'] : count($posts)); ?>)</h5>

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
                                <a class="page-link" href="<?php echo e(app_url('/tac-gia/' . (int) $author['id'] . '?page=' . $p)); ?>"><?php echo $p; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info">Tác giả này chưa có bài viết nào được xuất bản.</div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <?php include ROOT_PATH . '/views/components/sidebar.php'; ?>
    </div>
</div>
