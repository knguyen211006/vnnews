<?php
if (!function_exists('render_comment_tree')) {
    function render_comment_tree($comment, $level = 1)
    {
        $levelClass = $level === 2 ? 'comment-level-2 mt-3' : ($level >= 3 ? 'comment-level-3 mt-3' : 'mb-3');
        $displayName = !empty($comment['user_name']) ? $comment['user_name'] : (isset($comment['author_name']) ? $comment['author_name'] : 'Độc giả');
        $isAuthorBadge = !empty($comment['user_role']) && in_array($comment['user_role'], array('admin', 'author'), true);
        ?>
        <div class="<?php echo $levelClass; ?>" id="comment-<?php echo (int) $comment['id']; ?>">
            <div class="card border-0 bg-body-tertiary">
                <div class="card-body py-2 px-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width:28px;height:28px;font-size:0.75rem;">
                                <?php echo e(user_initials($displayName)); ?>
                            </span>
                            <strong class="small"><?php echo e($displayName); ?></strong>
                            <?php if ($isAuthorBadge): ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:0.68rem;">
                                    <?php echo $comment['user_role'] === 'admin' ? 'Quản trị viên' : 'Tác giả'; ?>
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:0.68rem;">Người dùng</span>
                            <?php endif; ?>
                        </div>
                        <small class="text-body-secondary" style="font-size:0.75rem;">
                            <?php echo e(time_ago_vn($comment['created_at'])); ?>
                        </small>
                    </div>
                    <p class="mb-1 small"><?php echo nl2br(e($comment['content'])); ?></p>
                    <?php if ($level < 3 && Auth::check()): ?>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none small btn-reply-comment"
                                data-comment-id="<?php echo (int) $comment['id']; ?>"
                                data-author-name="<?php echo e($displayName); ?>">
                            <i class="bi bi-reply me-1"></i>Trả lời
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php if (!empty($comment['replies'])): ?>
                <?php foreach ($comment['replies'] as $reply): ?>
                    <?php render_comment_tree($reply, min($level + 1, 3)); ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php
    }
}
