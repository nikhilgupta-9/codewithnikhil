<?php
/**
 * Live blog sitemap, served at /sitemap-blogs.xml (see .htaccess).
 * Built from the blogs table on every request, so a blog saved in the admin
 * shows its new lastmod straight away without writing any file on the server.
 * Falls back to the static sitemap-blogs.xml if the database is unreachable.
 */
header('Content-Type: application/xml; charset=UTF-8');
header('Cache-Control: public, max-age=600');

$urls = null;
try {
    require_once __DIR__ . '/config/connect.php';
    if (isset($conn) && $conn instanceof mysqli) {
        $res = $conn->query("SELECT `slug_url`, `updated_at`, `created_at` FROM `blogs` WHERE `status` = 'published' ORDER BY `id` DESC");
        if ($res) {
            $urls = [];
            while ($b = $res->fetch_assoc()) {
                $slug = trim((string) ($b['slug_url'] ?? ''), '/');
                if ($slug === '') {
                    continue;
                }
                $mod = !empty($b['updated_at']) ? $b['updated_at'] : ($b['created_at'] ?? 'now');
                $urls[] = [
                    'loc' => 'https://nikhilworks.com/blog/' . rawurlencode($slug) . '/',
                    'lastmod' => date('Y-m-d', strtotime($mod)),
                ];
            }
        }
    }
} catch (\Throwable $e) {
    $urls = null;
}

if ($urls === null) {
    readfile(__DIR__ . '/sitemap-blogs.xml');
    exit;
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
    echo '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>0.8</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
