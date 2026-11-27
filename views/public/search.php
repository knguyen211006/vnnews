<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?php echo e(app_url('/')); ?>">Trang chủ</a></li>
        <li class="breadcrumb-item active">Tìm kiếm</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3"><i class="bi bi-search me-2 text-primary"></i>Tìm kiếm tin tức</h4>
                <form action="<?php echo e(app_url('/tim-kiem')); ?>" method="GET" class="row g-2">
                    <div class="col-md-6">
                        <input type="search" name="q" class="form-control" placeholder="Nhập từ khóa bài viết..." value="<?php echo e(isset($filters['q']) ? $filters['q'] : ''); ?>">
                    </div>
                    <div class="col-md-4">
                        <select name="category" class="form-select">
                            <option value="">-- Tất cả chuyên mục --</option>
                            <?php if (!empty($allCategories)): ?>
                                <?php foreach ($allCategories as $catOpt): ?>
                                    <option value="<?php echo (int) $catOpt['id']; ?>" <?php echo ((string) (isset($filters['category']) ? $filters['category'] : '') === (string) $catOpt['id']) ? 'selected' : ''; ?>>
                                        <?php echo e($catOpt['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary">Tìm</button>
                    </div>
                </form>
                <div class="mt-3 small text-body-secondary">
                    Tìm thấy <strong><?php echo (int) (isset($result['total']) ? $result['total'] : 0); ?></strong> kết quả
                    <?php if (!empty($filters['q'])): ?>
                        cho từ khóa "<strong><?php echo e($filters['q']); ?></strong>"
                    <?php endif; ?>.
                </div>
            </div>
        </div>

        <?php if (!empty($result['items'])): ?>
            <?php $highlightKeyword = (string) (isset($filters['q']) ? $filters['q'] : ''); ?>
            <div class="d-flex flex-column gap-3 mb-4">
                <?php foreach ($result['items'] as $postItem): ?>
                    <?php include ROOT_PATH . '/views/components/post-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <?php if ((isset($result['last_page']) ? $result['last_page'] : 1) > 1): ?>
                <nav aria-label="Phân trang">
                    <ul class="pagination justify-content-center">
                        <?php for ($p = 1; $p <= (int) $result['last_page']; $p++): ?>
                            <?php
                            $qs = http_build_query(array_filter(array(
                                'q' => (isset($filters['q']) ? $filters['q'] : ''),
                                'category' => (isset($filters['category']) ? $filters['category'] : ''),
                                'page' => $p,
                            )));
                            ?>
                            <li class="page-item <?php echo $p === (int) $result['current_page'] ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo e(app_url('/tim-kiem?' . $qs)); ?>"><?php echo $p; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-warning">Không tìm thấy bài viết nào phù hợp.</div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <?php include ROOT_PATH . '/views/components/sidebar.php'; ?>
    </div>
</div>
