<!-- Sidebar dùng chung: Bài đọc nhiều & Chuyên mục & Tag Cloud -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-body border-bottom py-3">
        <h6 class="fw-bold mb-0 text-uppercase text-primary">
            <i class="bi bi-fire me-2 text-danger"></i>Đọc nhiều nhất
        </h6>
    </div>
    <div class="list-group list-group-flush">
        <?php if (!empty($topPosts)): ?>
            <?php foreach ($topPosts as $idx => $popPost): ?>
                <?php $popUrl = app_url('/' . (isset($popPost['category_slug']) ? $popPost['category_slug'] : 'tin-tuc') . '/' . $popPost['slug']); ?>
                <a href="<?php echo e($popUrl); ?>" class="list-group-item list-group-item-action py-3 d-flex gap-3 align-items-start">
                    <span class="badge rounded-pill <?php echo $idx < 3 ? 'bg-danger' : 'bg-secondary'; ?> fs-6 px-2 py-1">
                        <?php echo $idx + 1; ?>
                    </span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small lh-sm mb-1"><?php echo e($popPost['title']); ?></div>
                        <div class="text-body-secondary" style="font-size: 0.76rem;">
                            <span><?php echo e(isset($popPost['category_name']) ? $popPost['category_name'] : ''); ?></span> &bull;
                            <span><i class="bi bi-eye me-1"></i><?php echo number_format((int) (isset($popPost['views']) ? $popPost['views'] : 0)); ?> lượt xem</span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="p-3 text-muted small">Chưa có dữ liệu bài đọc nhiều.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Khối Chuyên mục -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-body border-bottom py-3">
        <h6 class="fw-bold mb-0 text-uppercase text-primary">
            <i class="bi bi-folder2-open me-2"></i>Chuyên mục
        </h6>
    </div>
    <div class="list-group list-group-flush">
        <?php if (!empty($navCategories)): ?>
            <?php foreach ($navCategories as $cat): ?>
                <a href="<?php echo e(app_url('/chuyen-muc/' . $cat['slug'])); ?>"
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <span class="fw-semibold"><?php echo e($cat['name']); ?></span>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill"><?php echo (int) (isset($cat['posts_count']) ? $cat['posts_count'] : 0); ?></span>
                </a>
                <?php if (!empty($cat['children'])): ?>
                    <?php foreach ($cat['children'] as $sub): ?>
                        <a href="<?php echo e(app_url('/chuyen-muc/' . $sub['slug'])); ?>"
                           class="list-group-item list-group-item-action ps-4 small d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-arrow-return-right me-1 text-muted"></i><?php echo e($sub['name']); ?></span>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill"><?php echo (int) (isset($sub['posts_count']) ? $sub['posts_count'] : 0); ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Khối Tag Cloud -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-body border-bottom py-3">
        <h6 class="fw-bold mb-0 text-uppercase text-primary">
            <i class="bi bi-tags-fill me-2"></i>Từ khóa nổi bật (Tags)
        </h6>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2">
            <?php if (!empty($popularTags)): ?>
                <?php foreach ($popularTags as $tagItem): ?>
                    <a href="<?php echo e(app_url('/tag/' . $tagItem['slug'])); ?>"
                       class="btn btn-sm btn-outline-secondary rounded-pill"
                       style="font-size: 0.8rem;">
                        #<?php echo e($tagItem['name']); ?>
                        <span class="text-muted">(<?php echo (int) (isset($tagItem['posts_count']) ? $tagItem['posts_count'] : 0); ?>)</span>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
