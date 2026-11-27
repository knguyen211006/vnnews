<div class="card border-0 shadow-sm" style="max-width: 720px;">
    <div class="card-header bg-body py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-sliders me-2 text-primary"></i>Cài đặt Hệ thống</h6>
    </div>
    <div class="card-body">
        <form action="<?php echo e(app_url('/dashboard/admin/settings')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="_method" value="PUT">

            <div class="mb-3">
                <label class="form-label small fw-semibold">Tên Website (Site Name)</label>
                <input type="text" name="site_name" class="form-control" value="<?php echo e(isset($settings['site_name']) ? $settings['site_name'] : 'VNNews CMS'); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Mô tả Website (SEO Description)</label>
                <textarea name="site_description" rows="3" class="form-control"><?php echo e(isset($settings['site_description']) ? $settings['site_description'] : ''); ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Email liên hệ tòa soạn</label>
                <input type="email" name="contact_email" class="form-control" value="<?php echo e(isset($settings['contact_email']) ? $settings['contact_email'] : 'toasoan@vnnews-cms.vn'); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Số bài viết mỗi trang</label>
                <input type="number" name="posts_per_page" class="form-control" value="<?php echo e(isset($settings['posts_per_page']) ? $settings['posts_per_page'] : '10'); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Chữ ký Footer</label>
                <input type="text" name="footer_text" class="form-control" value="<?php echo e(isset($settings['footer_text']) ? $settings['footer_text'] : ''); ?>">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>Lưu cài đặt
            </button>
        </form>
    </div>
</div>
