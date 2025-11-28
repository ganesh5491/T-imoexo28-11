<?php
/**
 * Quick Sitemap Regenerator
 * Run this to immediately update sitemap.xml with all published blogs
 */

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sitemap Regenerator</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 20px; }
        .success { color: #28a745; background: #d4edda; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .error { color: #dc3545; background: #f8d7da; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .info { color: #17a2b8; background: #d1ecf1; padding: 15px; border-radius: 5px; margin: 10px 0; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; overflow-x: auto; }
        code { background: #eee; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>🗂️ Sitemap Regenerator</h1>
    
<?php

// Database configuration
$dbConfig = [
    'host' => '82.25.105.94',
    'port' => 3306,
    'user' => 'timoexo_db',
    'password' => 'Cybaem@000',
    'database' => 'timoexo_db'
];

$baseUrl = 'https://www.t-imoexo.com';
$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    // Static pages
    $staticPages = [
    ['url' => '/', 'lastmod' => '2025-11-25', 'freq' => 'weekly', 'priority' => '1.0'],
    ['url' => '/services', 'lastmod' => '2025-11-25', 'freq' => 'weekly', 'priority' => '0.8'],
    ['url' => '/solutions', 'lastmod' => '2025-11-25', 'freq' => 'weekly', 'priority' => '0.8'],
    ['url' => '/about', 'lastmod' => '2025-11-25', 'freq' => 'monthly', 'priority' => '0.7'],
    ['url' => '/contact', 'lastmod' => '2025-11-25', 'freq' => 'monthly', 'priority' => '0.9'],
    ['url' => '/resources', 'lastmod' => '2025-11-25', 'freq' => 'weekly', 'priority' => '0.8']
    ];

    foreach ($staticPages as $page) {
    $xml .= "<url>\n";
        $xml .= " <loc>$baseUrl{$page['url']}</loc>\n";
        $xml .= " <lastmod>{$page['lastmod']}</lastmod>\n";
        $xml .= " <changefreq>{$page['freq']}</changefreq>\n";
        $xml .= " <priority>{$page['priority']}</priority>\n";
        $xml .= "</url>\n";
    }

    // Fetch ALL blog posts (published and drafts for verification)
    try {
    $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['database']};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // Get ALL published blogs
    $stmt = $pdo->query("SELECT id, slug, title, status, updated_at, created_at FROM blog_posts WHERE status =
    'published' ORDER BY created_at DESC");
    $blogs = $stmt->fetchAll();

    echo "<div class='info'>";
    echo "<h2>📊 Blog Posts Found (Status = Published):</h2>";
    echo "<p><strong>Total: " . count($blogs) . " blogs</strong></p>";
    echo "<pre>";
    foreach ($blogs as $blog) {
        echo "{$blog['id']} | {$blog['title']} | Slug: {$blog['slug']}\n";
    }
    echo "</pre>";
    echo "</div>";

    // Generate XML for each blog
    foreach ($blogs as $blog) {
    if (empty($blog['slug'])) continue;

    $lastmod = !empty($blog['updated_at']) ? $blog['updated_at'] : $blog['created_at'];
    $lastmodDate = date('Y-m-d', strtotime($lastmod));
    $safeSlug = htmlspecialchars($blog['slug'], ENT_XML1, 'UTF-8');

    $xml .= "<url>\n";
        $xml .= " <loc>$baseUrl/blog-post/$safeSlug/</loc>\n";
        $xml .= " <lastmod>$lastmodDate</lastmod>\n";
        $xml .= " <changefreq>weekly</changefreq>\n";
        $xml .= " <priority>0.6</priority>\n";
        $xml .= "</url>\n";
    }

    $xml .= '
</urlset>';

// Write to file
$sitemapPath = __DIR__ . '/sitemap.xml';
$bytesWritten = file_put_contents($sitemapPath, $xml);

if ($bytesWritten !== false) {
    echo "<div class='success'>";
    echo "<h2>✅ SUCCESS!</h2>";
    echo "<p><strong>Sitemap updated successfully!</strong></p>";
    echo "<p>File: <code>$sitemapPath</code></p>";
    echo "<p>Bytes written: <strong>" . number_format($bytesWritten) . "</strong></p>";
    echo "<p>Total blogs in sitemap: <strong>" . (6 + count($blogs)) . "</strong> (6 static pages + " . count($blogs) . " blog posts)</p>";
    echo "<p><a href='/sitemap.xml' target='_blank' style='color: #28a745;'>📄 View sitemap.xml</a></p>";
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "<h2>❌ ERROR!</h2>";
    echo "<p>Failed to write sitemap.xml file</p>";
    echo "<p>Check file permissions on public_html folder</p>";
    echo "</div>";
}

} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<h2>❌ DATABASE ERROR!</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Check database credentials</p>";
    echo "</div>";
}

echo "<div class='info'>";
echo "<h3>🔍 Debug Info:</h3>";
echo "<pre>";
echo "Directory: " . __DIR__ . "\n";
echo "Sitemap: " . __DIR__ . "/sitemap.xml\n";
echo "Exists: " . (file_exists(__DIR__ . '/sitemap.xml') ? '✅ YES' : '❌ NO') . "\n";
echo "Writable: " . (is_writable(__DIR__) ? '✅ YES' : '❌ NO') . "\n";
echo "PHP Version: " . phpversion() . "\n";
echo "</pre>";
echo "</div>";
?>
</body>
</html>