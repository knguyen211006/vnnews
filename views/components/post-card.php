<?php
$highlightKeyword = isset($highlightKeyword) ? (string) $highlightKeyword : '';
$postUrl = app_url('/' . (isset($postItem['category_slug']) ? $postItem['category_slug'] : 'tin-tuc') . '/' . $postItem['slug']);
$thumbUrl = post_thumbnail_url($postItem);
$pubDate = !empty($postItem['published_at']) ? $postItem['published_at'] : (isset($postItem['created_at']) ? $postItem['created_at'] : date('Y-m-d'));
$readMins = reading_time_minutes((isset($postItem['content']) ? $postItem['content'] : (isset($postItem['excerpt']) ? $postItem['excerpt'] : '')));
?>
<article class="card h-100 border-0 shadow-sm overflow-hidden">
    <div class="row g-0 h-100">
        <div class="col-md-4 overflow-hidden position-relative">
            <a href="<?php echo e($postUrl); ?>" class="d-block h-100">
                <img src="<?php echo e($thumbUrl); ?>"
                     alt="<?php echo e($postItem['title']); ?>"
                     loading="lazy"
                     class="w-100 h-100 post-card-img">
            </a>
            <?php if (!empty($postItem['category_name'])): ?>
                <a href="<?php echo e(app_url('/chuyen-muc/' . $postItem['category_slug'])); ?>"
                   class="badge bg-primary text-decoration-none position-absolute top-0 start-0 m-2 shadow-sm">
                    <?php echo e($postItem['category_name']); ?>
                </a>
            <?php endif; ?>
        </div>
        <div class="col-md-8">
            <div class="card-body d-flex flex-column h-100">
                <h5 class="card-title fw-bold mb-2">
                    <a href="<?php echo e($postUrl); ?>" class="text-body text-decoration-none">
                        <?php echo $highlightKeyword !== '' ? SearchService::highlight($postItem['title'], $highlightKeyword) : e($postItem['title']); ?>
                    </a>
                </h5>

                <p class="card-text text-body-secondary small mb-3 flex-grow-1">
                    <?php
                    $excerptShort = limit_text((string) (isset($postItem['excerpt']) ? $postItem['excerpt'] : ''), 165);
                    echo $highlightKeyword !== '' ? SearchService::highlight($excerptShort, $highlightKeyword) : e($excerptShort);
                    ?>
                </p>

                <div class="d-flex flex-wrap justify-content-between align-items-center small text-body-secondary mt-auto pt-2 border-top">
                    <div class="d-flex align-items-center gap-2">
                        <?php if (!empty($postItem['author_name'])): ?>
                            <a href="<?php echo e(app_url('/tac-gia/' . (int) $postItem['user_id'])); ?>" class="text-decoration-none text-body-secondary fw-medium">
                                <i class="bi bi-person-circle me-1 text-primary"></i><?php echo e($postItem['author_name']); ?>
                            </a>
                        <?php endif; ?>
                        <span>&bull;</span>
                        <span><i class="bi bi-clock me-1"></i><?php echo date('d/m/Y', strtotime((string) $pubDate)); ?></span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span title="Lượt xem"><i class="bi bi-eye me-1"></i><?php echo number_format((int) (isset($postItem['views']) ? $postItem['views'] : 0)); ?></span>
                        <span title="Thời gian đọc ước tính"><i class="bi bi-book me-1"></i><?php echo $readMins; ?> phút</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</article>
