<?php
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc><?php echo e(app_url('/')); ?></loc>
        <changefreq>hourly</changefreq>
        <priority>1.0</priority>
    </url>
    <?php foreach ($categories as $cat): ?>
    <url>
        <loc><?php echo e(app_url('/chuyen-muc/' . $cat['slug'])); ?></loc>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>
    <?php endforeach; ?>
    <?php foreach ($posts as $p): ?>
    <url>
        <loc><?php echo e(app_url('/' . $p['category_slug'] . '/' . $p['slug'])); ?></loc>
        <lastmod><?php echo date('c', strtotime((string) (isset($p['updated_at']) ? $p['updated_at'] : $p['published_at']))); ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <?php endforeach; ?>
</urlset>
