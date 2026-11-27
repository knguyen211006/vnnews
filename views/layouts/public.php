<?php
$siteName = get_setting('site_name', 'VNNews CMS');
$siteDescription = get_setting('site_description', 'Hệ thống quản lý tin tức & blog nhiều tác giả (Multi-Author CMS) bằng PHP thuần, MySQL & Bootstrap 5.');
$pageTitle = isset($title) ? $title : (isset($pageTitle) ? $pageTitle : ($siteName . ' - Tin tức & Blog Công nghệ, Đời sống'));
$metaDescription = isset($metaDescription) ? $metaDescription : $siteDescription;
$currentUser = Auth::user();
$reqPath = parse_url((isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/'), PHP_URL_PATH);
$prefix = base_path_prefix();
if ($prefix !== '' && strpos((string) $reqPath, $prefix) === 0) {
    $reqPath = substr((string) $reqPath, strlen($prefix));
}
?>
<!DOCTYPE html>
<html lang="vi" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <meta name="description" content="<?php echo e($metaDescription); ?>">
    <link rel="icon" type="image/x-icon" href="<?php echo e(app_url('/favicon.ico')); ?>">

    <!-- Google Fonts: Be Vietnam Pro -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.65;
        }
        .navbar-brand-logo { font-weight: 800; letter-spacing: -0.5px; font-size: 1.5rem; }
        .post-card-img { height: 210px; object-fit: cover; transition: transform 0.35s ease; }
        .card:hover .post-card-img { transform: scale(1.04); }
        .hero-featured-img { height: 420px; object-fit: cover; }
        @media (max-width: 767.98px) { .hero-featured-img { height: 260px; } }
        .article-content { font-size: 1.07rem; line-height: 1.85; }
        .article-content img { max-width: 100%; height: auto; border-radius: 0.5rem; margin: 1.25rem 0; }
        .article-content h2, .article-content h3 { margin-top: 1.75rem; margin-bottom: 0.75rem; font-weight: 700; }
        .article-content blockquote { border-left: 4px solid #0d6efd; padding: 0.75rem 1.25rem; background: rgba(13,110,253,0.06); border-radius: 0 0.5rem 0.5rem 0; font-style: italic; }
        .comment-level-2 { margin-left: 2.5rem; border-left: 2px solid var(--bs-border-color); padding-left: 1rem; }
        .comment-level-3 { margin-left: 4.5rem; border-left: 2px solid var(--bs-border-color); padding-left: 1rem; }
        @media (max-width: 575.98px) {
            .comment-level-2 { margin-left: 1.25rem; }
            .comment-level-3 { margin-left: 2.25rem; }
        }
    </style>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('vnnews_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
</head>
<body class="d-flex flex-column min-vh-100 bg-body-tertiary">

    <!-- Thanh Topbar -->
    <div class="bg-primary text-white py-1 small">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-calendar3 me-1"></i><?php echo date('d/m/Y'); ?></span>
                <span class="d-none d-md-inline"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Tin tức cập nhật liên tục 24/7</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <?php if ($currentUser): ?>
                    <?php $cleanName = trim((string) preg_replace('/\s*\(.*?\)\s*/', '', (string) $currentUser['name'])); ?>
                    <?php if (in_array($currentUser['role'], array('admin', 'author'), true)): ?>
                        <a href="<?php echo e(app_url('/dashboard')); ?>" class="text-white fw-semibold text-decoration-none">
                            <i class="bi bi-speedometer2 me-1"></i>Bảng điều khiển (<?php echo e($cleanName !== '' ? $cleanName : $currentUser['name']); ?>)
                        </a>
                        <a href="<?php echo e(app_url('/dashboard/posts/create')); ?>" class="text-white text-decoration-none d-none d-md-inline">
                            <i class="bi bi-pencil-square me-1"></i>Viết bài
                        </a>
                    <?php else: ?>
                        <span class="text-white fw-semibold">
                            <i class="bi bi-person-check-fill me-1"></i><?php echo e($cleanName !== '' ? $cleanName : $currentUser['name']); ?> <span class="badge bg-light text-primary ms-1">USER</span>
                        </span>
                    <?php endif; ?>
                    <a href="<?php echo e(app_url('/dashboard/profile')); ?>" class="text-white text-decoration-none d-none d-lg-inline">
                        <i class="bi bi-person-circle me-1"></i>Hồ sơ
                    </a>
                    <form action="<?php echo e(app_url('/dang-xuat')); ?>" method="POST" class="d-inline m-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-sm btn-light text-danger fw-semibold py-0 px-2" style="font-size: 0.78rem;">
                            <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(app_url('/dang-nhap')); ?>" class="text-white text-decoration-none">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập
                    </a>
                    <a href="<?php echo e(app_url('/dang-ky')); ?>" class="text-white text-decoration-none fw-semibold">
                        <i class="bi bi-person-plus me-1"></i>Đăng ký tài khoản
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Header & Navbar -->
    <header class="bg-body shadow-sm sticky-top">
        <nav class="navbar navbar-expand-lg py-2">
            <div class="container">
                <a class="navbar-brand navbar-brand-logo text-primary d-flex align-items-center gap-2" href="<?php echo e(app_url('/')); ?>">
                    <i class="bi bi-newspaper"></i>
                    <span>VNNews<span class="text-body">CMS</span></span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($reqPath === '/' || $reqPath === '') ? 'active fw-bold text-primary' : ''; ?>" href="<?php echo e(app_url('/')); ?>">
                                <i class="bi bi-house-door me-1"></i>Trang chủ
                            </a>
                        </li>
                        <?php if (!empty($navCategories)): ?>
                            <?php foreach ($navCategories as $navCat): ?>
                                <?php if (!empty($navCat['children'])): ?>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="<?php echo e(app_url('/chuyen-muc/' . $navCat['slug'])); ?>" role="button" data-bs-toggle="dropdown">
                                            <?php echo e($navCat['name']); ?>
                                        </a>
                                        <ul class="dropdown-menu shadow-sm border-0">
                                            <li>
                                                <a class="dropdown-item fw-semibold" href="<?php echo e(app_url('/chuyen-muc/' . $navCat['slug'])); ?>">
                                                    Tất cả <?php echo e($navCat['name']); ?>
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <?php foreach ($navCat['children'] as $childCat): ?>
                                                <li>
                                                    <a class="dropdown-item" href="<?php echo e(app_url('/chuyen-muc/' . $childCat['slug'])); ?>">
                                                        <i class="bi bi-chevron-right small me-1 text-muted"></i><?php echo e($childCat['name']); ?>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </li>
                                <?php else: ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo e(app_url('/chuyen-muc/' . $navCat['slug'])); ?>"><?php echo e($navCat['name']); ?></a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>

                    <!-- Tìm kiếm + Dark Mode -->
                    <div class="d-flex align-items-center gap-2">
                        <form action="<?php echo e(app_url('/tim-kiem')); ?>" method="GET" class="d-flex" role="search">
                            <div class="input-group input-group-sm">
                                <input type="search" name="q" class="form-control" placeholder="Tìm tin tức..." value="<?php echo e(isset($_GET['q']) ? $_GET['q'] : ''); ?>" aria-label="Tìm kiếm">
                                <button class="btn btn-primary" type="submit" title="Tìm kiếm">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>

                        <button type="button" id="themeToggleBtn" class="btn btn-sm btn-outline-secondary" title="Chuyển chế độ Sáng / Tối">
                            <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                        </button>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Thông báo Flash -->
    <div class="container mt-3">
        <?php include ROOT_PATH . '/views/components/alert-toast.php'; ?>
    </div>

    <!-- Nội dung chính -->
    <main class="flex-grow-1 py-4">
        <div class="container">
            <?php echo $content; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-body border-top py-5 mt-auto">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <h5 class="fw-bold text-primary mb-3">
                        <i class="bi bi-newspaper me-2"></i><?php echo e($siteName); ?>
                    </h5>
                    <p class="text-body-secondary small mb-3"><?php echo e($siteDescription); ?></p>
                    <p class="small text-body-secondary mb-0">
                        <i class="bi bi-geo-alt me-1 text-primary"></i> Tòa soạn: Khu Công nghệ cao, TP. Hồ Chí Minh<br>
                        <i class="bi bi-envelope me-1 text-primary"></i> Email: toasoan@vnnews-cms.vn
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="fw-bold mb-3">Chuyên mục chính</h6>
                    <ul class="list-unstyled small">
                        <?php if (!empty($navCategories)): ?>
                            <?php foreach ($navCategories as $cat): ?>
                                <li class="mb-2">
                                    <a href="<?php echo e(app_url('/chuyen-muc/' . $cat['slug'])); ?>" class="text-decoration-none text-body-secondary">
                                        <i class="bi bi-chevron-right small me-1"></i><?php echo e($cat['name']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="fw-bold mb-3">Liên kết nhanh</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?php echo e(app_url('/')); ?>" class="text-decoration-none text-body-secondary">Trang chủ</a></li>
                        <li class="mb-2"><a href="<?php echo e(app_url('/tim-kiem')); ?>" class="text-decoration-none text-body-secondary">Tìm kiếm bài viết</a></li>
                        <li class="mb-2"><a href="<?php echo e(app_url('/dang-nhap')); ?>" class="text-decoration-none text-body-secondary">Đăng nhập Tác giả / Admin</a></li>
                        <li class="mb-2"><a href="<?php echo e(app_url('/sitemap.xml')); ?>" class="text-decoration-none text-body-secondary">Sitemap XML (SEO)</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small text-body-secondary">
                <div>&copy; <?php echo date('Y'); ?> <strong><?php echo e($siteName); ?></strong>. Đồ án Backend 1 — PHP Thuần &amp; MySQL.</div>
                <div>Bootstrap 5.3 + TinyMCE 6 + PDO MySQL</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const btn = document.getElementById('themeToggleBtn');
            const icon = document.getElementById('themeIcon');
            function syncIcon(theme) {
                if (!icon) return;
                icon.className = theme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill';
            }
            syncIcon(document.documentElement.getAttribute('data-bs-theme') || 'light');
            if (btn) {
                btn.addEventListener('click', function() {
                    const curr = document.documentElement.getAttribute('data-bs-theme') || 'light';
                    const next = curr === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-bs-theme', next);
                    localStorage.setItem('vnnews_theme', next);
                    syncIcon(next);
                });
            }
        })();
    </script>
</body>
</html>
