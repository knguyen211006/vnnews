<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-body-secondary small fw-semibold">Tổng bài viết</div>
                    <div class="fs-3 fw-bold text-primary"><?php echo number_format((int) (isset($stats['total_posts']) ? $stats['total_posts'] : 0)); ?></div>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3"><i class="bi bi-file-earmark-text fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-body-secondary small fw-semibold">Đã xuất bản</div>
                    <div class="fs-3 fw-bold text-success"><?php echo number_format((int) (isset($stats['published_posts']) ? $stats['published_posts'] : 0)); ?></div>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-circle p-3"><i class="bi bi-check-circle fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-body-secondary small fw-semibold">Chờ duyệt</div>
                    <div class="fs-3 fw-bold text-warning"><?php echo number_format((int) (isset($stats['pending_posts']) ? $stats['pending_posts'] : 0)); ?></div>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3"><i class="bi bi-hourglass-split fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-body-secondary small fw-semibold">Tổng lượt xem</div>
                    <div class="fs-3 fw-bold text-info"><?php echo number_format((int) (isset($stats['total_views']) ? $stats['total_views'] : 0)); ?></div>
                </div>
                <div class="bg-info bg-opacity-10 text-info rounded-circle p-3"><i class="bi bi-eye fs-4"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-body py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>Lượt xem 30 ngày gần nhất</h6>
            </div>
            <div class="card-body">
                <canvas id="viewsChart" height="110"></canvas>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Bài viết gần đây</h6>
                <a href="<?php echo e(app_url('/dashboard/posts')); ?>" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Tiêu đề</th>
                            <th>Chuyên mục</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Lượt xem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentPosts)): ?>
                            <?php foreach ($recentPosts as $rp): ?>
                                <tr>
                                    <td class="fw-semibold">
                                        <a href="<?php echo e(app_url('/dashboard/posts/' . (int) $rp['id'] . '/edit')); ?>" class="text-decoration-none">
                                            <?php echo e(limit_text($rp['title'], 55)); ?>
                                        </a>
                                    </td>
                                    <td><?php echo e(isset($rp['category_name']) ? $rp['category_name'] : ''); ?></td>
                                    <td><?php echo post_status_badge($rp['status']); ?></td>
                                    <td class="text-end"><?php echo number_format((int) (isset($rp['views']) ? $rp['views'] : 0)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Chưa có bài viết nào.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-lightning-charge me-2 text-warning"></i>Thao tác nhanh</h6>
                <div class="d-grid gap-2">
                    <a href="<?php echo e(app_url('/dashboard/posts/create')); ?>" class="btn btn-primary">
                        <i class="bi bi-pencil-square me-1"></i>Viết bài mới
                    </a>
                    <a href="<?php echo e(app_url('/dashboard/posts')); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-list-ul me-1"></i>Quản lý bài viết
                    </a>
                    <?php if (Auth::isAdmin()): ?>
                        <a href="<?php echo e(app_url('/dashboard/admin/moderation')); ?>" class="btn btn-outline-danger">
                            <i class="bi bi-check2-square me-1"></i>Hàng đợi duyệt bài
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('viewsChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode(isset($chartLabels) ? $chartLabels : array()); ?>,
            datasets: [{
                label: 'Lượt xem',
                data: <?php echo json_encode(isset($chartData) ? $chartData : array()); ?>,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.12)',
                fill: true,
                tension: 0.35
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
});
</script>
