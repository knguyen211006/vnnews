<?php
$isEdit = !empty($post);
$actionUrl = $isEdit ? app_url('/dashboard/posts/' . (int) $post['id']) : app_url('/dashboard/posts');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><?php echo $isEdit ? 'Chỉnh sửa bài viết' : 'Viết bài mới'; ?></h5>
    <a href="<?php echo e(app_url('/dashboard/posts')); ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại
    </a>
</div>

<form action="<?php echo e($actionUrl); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php if ($isEdit): ?>
        <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tiêu đề bài viết <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-lg" value="<?php echo e(isset($post['title']) ? $post['title'] : old('title')); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tóm tắt ngắn (Excerpt)</label>
                        <textarea name="excerpt" rows="3" class="form-control" placeholder="Mô tả ngắn hiển thị ở trang chủ..."><?php echo e(isset($post['excerpt']) ? $post['excerpt'] : old('excerpt')); ?></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Nội dung chi tiết <span class="text-danger">*</span></label>
                        <textarea name="content" id="postContentEditor" rows="16" class="form-control"><?php echo e(isset($post['content']) ? $post['content'] : old('content')); ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-body py-3"><h6 class="fw-bold mb-0">Xuất bản &amp; Chuyên mục</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Chuyên mục <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Chọn chuyên mục --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo (int) $cat['id']; ?>" <?php echo ((string) (isset($post['category_id']) ? $post['category_id'] : old('category_id')) === (string) $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo e($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if (Auth::isAdmin()): ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Trạng thái</label>
                            <select name="status" class="form-select">
                                <?php $curStatus = (isset($post['status']) ? $post['status'] : 'draft'); ?>
                                <option value="draft" <?php echo $curStatus === 'draft' ? 'selected' : ''; ?>>Bản nháp</option>
                                <option value="pending" <?php echo $curStatus === 'pending' ? 'selected' : ''; ?>>Chờ duyệt</option>
                                <option value="published" <?php echo $curStatus === 'published' ? 'selected' : ''; ?>>Xuất bản ngay</option>
                                <option value="rejected" <?php echo $curStatus === 'rejected' ? 'selected' : ''; ?>>Từ chối</option>
                            </select>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeaturedCheck" <?php echo !empty($post['is_featured']) ? 'checked' : ''; ?>>
                            <label class="form-check-label small fw-semibold" for="isFeaturedCheck">Đánh dấu Tin nổi bật (Hero)</label>
                        </div>
                    <?php else: ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Hành động</label>
                            <select name="action_type" class="form-select">
                                <option value="draft">Lưu bản nháp</option>
                                <option value="pending">Gửi bài chờ Admin duyệt</option>
                            </select>
                        </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold">
                            <i class="bi bi-save me-1"></i><?php echo $isEdit ? 'Cập nhật bài viết' : 'Lưu bài viết'; ?>
                        </button>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-body py-3"><h6 class="fw-bold mb-0">Ảnh đại diện (Thumbnail)</h6></div>
                <div class="card-body">
                    <?php if ($isEdit && !empty($post['thumbnail'])): ?>
                        <img src="<?php echo e(post_thumbnail_url($post)); ?>" class="img-fluid rounded mb-2" style="max-height:160px;width:100%;object-fit:cover;" alt="">
                    <?php endif; ?>
                    <input type="file" name="thumbnail" class="form-control form-control-sm" accept="image/*">
                    <div class="form-text small">Hỗ trợ JPG, PNG, WEBP. Tối đa 4MB.</div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-body py-3"><h6 class="fw-bold mb-0">Thẻ từ khóa (Tags)</h6></div>
                <div class="card-body" style="max-height: 220px; overflow-y: auto;">
                    <?php foreach ($tags as $t): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tags[]" value="<?php echo (int) $t['id']; ?>" id="tag-<?php echo (int) $t['id']; ?>"
                                <?php echo in_array((int) $t['id'], (isset($selectedTags) ? $selectedTags : array()), true) ? 'checked' : ''; ?>>
                            <label class="form-check-label small" for="tag-<?php echo (int) $t['id']; ?>">
                                #<?php echo e($t['name']); ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: '#postContentEditor',
    height: 480,
    menubar: true,
    plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table wordcount',
    toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image media | code fullscreen',
    images_upload_url: '<?php echo e(app_url('/dashboard/upload-image')); ?>',
    automatic_uploads: true
});
</script>
