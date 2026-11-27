<?php
// Hero Featured Posts
if (!empty($featuredPosts)):
    $mainFeatured = $featuredPosts[0];
    $subFeatured = array_slice($featuredPosts, 1, 2);
    $mainUrl = app_url('/' . (isset($mainFeatured['category_slug']) ? $mainFeatured['category_slug'] : 'tin-tuc') . '/' . $mainFeatured['slug']);
?>
<section class="mb-5">
    <div class="row g-4">
        <div class="<?php echo !empty($subFeatured) ? 'col-lg-8' : 'col-12'; ?>">
            <div class="card border-0 shadow-sm overflow-hidden h-100 text-bg-dark position-relative">
                <img src="<?php echo e(post_thumbnail_url($mainFeatured)); ?>" class="card-img hero-featured-img opacity-75" alt="<?php echo e($mainFeatured['title']); ?>">
                <div class="card-img-overlay d-flex flex-column justify-content-end" style="background: linear-gradient(180deg, transparent 25%, rgba(0,0,0,0.86) 100%);">
                    <div class="mb-2">
                        <span class="badge bg-danger me-1"><i class="bi bi-star-fill me-1"></i>Nổi bật</span>
                        <?php if (!empty($mainFeatured['category_name'])): ?>
                            <span class="badge bg-primary"><?php echo e($mainFeatured['category_name']); ?></span>
                        <?php endif; ?>
                    </div>
                    <h2 class="card-title fw-bold mb-2">
                        <a href="<?php echo e($mainUrl); ?>" class="text-white text-decoration-none stretched-link">
                            <?php echo e($mainFeatured['title']); ?>
                        </a>
                    </h2>
                    <p class="card-text small text-light opacity-75 d-none d-sm-block mb-2">
                        <?php echo e(limit_text((string) (isset($mainFeatured['excerpt']) ? $mainFeatured['excerpt'] : ''), 150)); ?>
                    </p>
                    <div class="small text-light opacity-75">
                        <i class="bi bi-person me-1"></i><?php echo e(isset($mainFeatured['author_name']) ? $mainFeatured['author_name'] : ''); ?> &bull;
                        <i class="bi bi-eye ms-2 me-1"></i><?php echo number_format((int) (isset($mainFeatured['views']) ? $mainFeatured['views'] : 0)); ?> lượt xem
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($subFeatured)): ?>
            <div class="col-lg-4 d-flex flex-column gap-3">
                <?php foreach ($subFeatured as $sub): ?>
                    <?php $subUrl = app_url('/' . (isset($sub['category_slug']) ? $sub['category_slug'] : 'tin-tuc') . '/' . $sub['slug']); ?>
                    <div class="card border-0 shadow-sm overflow-hidden flex-fill">
                        <div class="row g-0 h-100">
                            <div class="col-5">
                                <img src="<?php echo e(post_thumbnail_url($sub)); ?>" class="w-100 h-100" style="object-fit: cover; min-height: 130px;" alt="<?php echo e($sub['title']); ?>">
                            </div>
                            <div class="col-7">
                                <div class="card-body p-3 d-flex flex-column h-100">
                                    <?php if (!empty($sub['category_name'])): ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary align-self-start mb-1" style="font-size:0.7rem;">
                                            <?php echo e($sub['category_name']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <h6 class="fw-bold small mb-2 lh-base">
                                        <a href="<?php echo e($subUrl); ?>" class="text-body text-decoration-none stretched-link">
                                            <?php echo e(limit_text($sub['title'], 120)); ?>
                                        </a>
                                    </h6>
                                    <div class="mt-auto text-body-secondary" style="font-size: 0.74rem;">
                                        <i class="bi bi-clock me-1"></i><?php echo date('d/m/Y', strtotime((string) (isset($sub['published_at']) ? $sub['published_at'] : $sub['created_at']))); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<div class="row g-4">
    <!-- Cột trái: Tin mới nhất + Khối theo chuyên mục -->
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-primary border-2">
            <h4 class="fw-bold mb-0 text-primary">
                <i class="bi bi-clock-history me-2"></i>Tin tức mới nhất
            </h4>
            <span class="text-body-secondary small"><?php echo (int) (isset($pagination['total']) ? $pagination['total'] : 0); ?> bài viết</span>
        </div>

        <?php if (!empty($latestPosts)): ?>
            <div class="d-flex flex-column gap-3 mb-4">
                <?php foreach ($latestPosts as $postItem): ?>
                    <?php include ROOT_PATH . '/views/components/post-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <?php if ((isset($pagination['last_page']) ? $pagination['last_page'] : 1) > 1): ?>
                <nav aria-label="Phân trang">
                    <ul class="pagination justify-content-center">
                        <?php
                        $curPage = (int) $pagination['current_page'];
                        $lastPage = (int) $pagination['last_page'];
                        for ($p = 1; $p <= $lastPage; $p++):
                        ?>
                            <li class="page-item <?php echo $p === $curPage ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo e(app_url('/?page=' . $p)); ?>"><?php echo $p; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info">Chưa có bài viết nào được xuất bản.</div>
        <?php endif; ?>

        <!-- Khối theo chuyên mục -->
        <?php if (!empty($categoryBlocks)): ?>
            <?php foreach ($categoryBlocks as $block): ?>
                <section class="mt-5">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-folder2-open text-primary me-2"></i><?php echo e($block['name']); ?>
                        </h5>
                        <a href="<?php echo e(app_url('/chuyen-muc/' . $block['slug'])); ?>" class="btn btn-sm btn-outline-primary">
                            Xem thêm <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="row g-3">
                        <?php foreach ($block['posts'] as $bPost): ?>
                            <?php $bUrl = app_url('/' . (isset($bPost['category_slug']) ? $bPost['category_slug'] : 'tin-tuc') . '/' . $bPost['slug']); ?>
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                                    <img src="<?php echo e(post_thumbnail_url($bPost)); ?>" class="card-img-top" style="height: 165px; object-fit: cover;" alt="<?php echo e($bPost['title']); ?>">
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="fw-bold mb-2">
                                            <a href="<?php echo e($bUrl); ?>" class="text-body text-decoration-none stretched-link">
                                                <?php echo e($bPost['title']); ?>
                                            </a>
                                        </h6>
                                        <div class="mt-auto small text-body-secondary">
                                            <span><?php echo e(isset($bPost['author_name']) ? $bPost['author_name'] : ''); ?></span> &bull;
                                            <span><?php echo date('d/m/Y', strtotime((string) (isset($bPost['published_at']) ? $bPost['published_at'] : $bPost['created_at']))); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Sidebar phải -->
    <div class="col-lg-4">
        <?php include ROOT_PATH . '/views/components/sidebar.php'; ?>
    </div>
</div>
