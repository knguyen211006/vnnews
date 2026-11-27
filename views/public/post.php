<?php
$postUrl = app_url('/' . (isset($post['category_slug']) ? $post['category_slug'] : 'tin-tuc') . '/' . $post['slug']);
$pubDate = !empty($post['published_at']) ? $post['published_at'] : $post['created_at'];
$readMins = reading_time_minutes(isset($post['content']) ? $post['content'] : '');
$currentUser = Auth::user();
?>
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?php echo e(app_url('/')); ?>">Trang chủ</a></li>
        <?php if (!empty($parentCategory)): ?>
            <li class="breadcrumb-item">
                <a href="<?php echo e(app_url('/chuyen-muc/' . $parentCategory['slug'])); ?>"><?php echo e($parentCategory['name']); ?></a>
            </li>
        <?php endif; ?>
        <li class="breadcrumb-item">
            <a href="<?php echo e(app_url('/chuyen-muc/' . $post['category_slug'])); ?>"><?php echo e($post['category_name']); ?></a>
        </li>
        <li class="breadcrumb-item active text-truncate" style="max-width: 240px;"><?php echo e($post['title']); ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <article class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4 p-md-5">
                <div class="mb-3">
                    <a href="<?php echo e(app_url('/chuyen-muc/' . $post['category_slug'])); ?>" class="badge bg-primary text-decoration-none">
                        <?php echo e($post['category_name']); ?>
                    </a>
                    <?php if (!empty($post['is_featured'])): ?>
                        <span class="badge bg-danger ms-1"><i class="bi bi-star-fill me-1"></i>Nổi bật</span>
                    <?php endif; ?>
                </div>

                <h1 class="fw-bold mb-3"><?php echo e($post['title']); ?></h1>

                <div class="d-flex flex-wrap align-items-center gap-3 small text-body-secondary pb-3 mb-4 border-bottom">
                    <a href="<?php echo e(app_url('/tac-gia/' . (int) $post['user_id'])); ?>" class="text-decoration-none text-body fw-semibold d-flex align-items-center gap-2">
                        <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:30px;height:30px;font-size:0.75rem;">
                            <?php echo e(user_initials($post['author_name'])); ?>
                        </span>
                        <?php echo e($post['author_name']); ?>
                    </a>
                    <span><i class="bi bi-calendar3 me-1"></i><?php echo date('d/m/Y H:i', strtotime((string) $pubDate)); ?></span>
                    <span><i class="bi bi-eye me-1"></i><?php echo number_format((int) $post['views']); ?> lượt xem</span>
                    <span><i class="bi bi-book me-1"></i><?php echo $readMins; ?> phút đọc</span>
                </div>

                <?php if (!empty($post['excerpt'])): ?>
                    <p class="lead fs-6 fw-semibold text-body-secondary mb-4"><?php echo e($post['excerpt']); ?></p>
                <?php endif; ?>

                <div class="mb-4 text-center">
                    <img src="<?php echo e(post_thumbnail_url($post)); ?>" alt="<?php echo e($post['title']); ?>" class="img-fluid rounded shadow-sm w-100" style="max-height: 450px; object-fit: cover;">
                </div>

                <div class="article-content">
                    <?php echo $post['content']; ?>
                </div>

                <?php if (!empty($tags)): ?>
                    <div class="mt-4 pt-3 border-top d-flex flex-wrap align-items-center gap-2">
                        <span class="small fw-semibold text-body-secondary"><i class="bi bi-tags me-1"></i>Từ khóa:</span>
                        <?php foreach ($tags as $t): ?>
                            <a href="<?php echo e(app_url('/tag/' . $t['slug'])); ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
                                #<?php echo e($t['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>

        <!-- Thông tin Tác giả -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold fs-5 flex-shrink-0" style="width:56px;height:56px;">
                    <?php echo e(user_initials($post['author_name'])); ?>
                </span>
                <div>
                    <div class="small text-body-secondary">Tác giả bài viết</div>
                    <h6 class="fw-bold mb-1">
                        <a href="<?php echo e(app_url('/tac-gia/' . (int) $post['user_id'])); ?>" class="text-decoration-none">
                            <?php echo e($post['author_name']); ?>
                        </a>
                    </h6>
                    <?php if (!empty($post['author_bio'])): ?>
                        <p class="small text-body-secondary mb-0"><?php echo e($post['author_bio']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Bình luận -->
        <div class="card border-0 shadow-sm mb-4" id="comments-section">
            <div class="card-header bg-body py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-chat-dots me-2 text-primary"></i>Bình luận (<?php echo (int) $commentsCount; ?>)</h5>
            </div>
            <div class="card-body p-4">
                <?php if ($currentUser): ?>
                    <form id="commentForm" action="<?php echo e(app_url('/bai-viet/' . (int) $post['id'] . '/binh-luan')); ?>" method="POST" class="mb-4">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="parent_id" id="commentParentId" value="">
                        <div id="replyingToBanner" class="alert alert-info py-2 small d-none justify-content-between align-items-center">
                            <span>Đang trả lời: <strong id="replyingToName"></strong></span>
                            <button type="button" class="btn-close btn-sm" id="cancelReplyBtn"></button>
                        </div>

                        <div class="small text-body-secondary mb-2">
                            <i class="bi bi-person-check-fill text-success me-1"></i>Đang bình luận với tài khoản: <strong><?php echo e($currentUser['name']); ?></strong>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary ms-1">
                                <?php echo $currentUser['role'] === 'admin' ? 'Quản trị viên' : ($currentUser['role'] === 'author' ? 'Tác giả' : 'Người dùng'); ?>
                            </span>
                        </div>

                        <div class="mb-2">
                            <textarea name="content" rows="3" class="form-control" placeholder="Nhập nội dung bình luận của bạn..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-send me-1"></i>Gửi bình luận
                        </button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning border-0 shadow-sm d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                        <div>
                            <div class="fw-bold"><i class="bi bi-lock-fill me-1"></i>Yêu cầu đăng nhập để bình luận</div>
                            <div class="small">Bạn cần đăng nhập hoặc đăng ký tài khoản Người dùng để tham gia bình luận bài viết này.</div>
                        </div>
                        <div class="d-flex gap-2 flex-shrink-0">
                            <a href="<?php echo e(app_url('/dang-nhap')); ?>" class="btn btn-primary btn-sm fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập
                            </a>
                            <a href="<?php echo e(app_url('/dang-ky')); ?>" class="btn btn-outline-dark btn-sm fw-semibold">
                                <i class="bi bi-person-plus me-1"></i>Đăng ký
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php include ROOT_PATH . '/views/components/comment-item.php'; ?>
                <div id="commentsList">
                    <?php if (!empty($comments)): ?>
                        <?php foreach ($comments as $cmt): ?>
                            <?php render_comment_tree($cmt, 1); ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-body-secondary small mb-0">Chưa có bình luận nào. Hãy là người đầu tiên bình luận!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Bài viết liên quan -->
        <?php if (!empty($relatedPosts)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-body py-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-collection me-2 text-primary"></i>Bài viết liên quan</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php foreach ($relatedPosts as $rel): ?>
                            <?php $relUrl = app_url('/' . (isset($rel['category_slug']) ? $rel['category_slug'] : 'tin-tuc') . '/' . $rel['slug']); ?>
                            <div class="col-md-6">
                                <div class="card border-0 bg-body-tertiary h-100 overflow-hidden">
                                    <img src="<?php echo e(post_thumbnail_url($rel)); ?>" class="card-img-top" style="height:140px;object-fit:cover;" alt="<?php echo e($rel['title']); ?>">
                                    <div class="card-body p-3">
                                        <h6 class="fw-bold small mb-0">
                                            <a href="<?php echo e($relUrl); ?>" class="text-body text-decoration-none stretched-link">
                                                <?php echo e($rel['title']); ?>
                                            </a>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <?php include ROOT_PATH . '/views/components/sidebar.php'; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const parentInput = document.getElementById('commentParentId');
    const banner = document.getElementById('replyingToBanner');
    const nameEl = document.getElementById('replyingToName');
    const cancelBtn = document.getElementById('cancelReplyBtn');

    document.querySelectorAll('.btn-reply-comment').forEach(function(btn) {
        btn.addEventListener('click', function() {
            parentInput.value = btn.getAttribute('data-comment-id');
            nameEl.textContent = btn.getAttribute('data-author-name');
            banner.classList.remove('d-none');
            banner.classList.add('d-flex');
            document.getElementById('commentForm').scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            parentInput.value = '';
            banner.classList.add('d-none');
            banner.classList.remove('d-flex');
        });
    }
});
</script>
