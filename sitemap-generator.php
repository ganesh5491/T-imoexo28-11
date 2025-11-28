<?php
/**
 * Dynamic Sitemap Generator
 * Automatically includes all published blog posts from database
 */

header('Content-Type: application/xml; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Database configuration
$dbConfig = [
    'host' => '82.25.105.94',
    'port' => 3306,
    'user' => 'timoexo_db',
    'password' => 'Cybaem@000',
    'database' => 'timoexo_db'
];

// Try to load from .env if available
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $envLines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($envLines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            if ($key === 'DB_HOST') $dbConfig['host'] = $value;
            if ($key === 'DB_PORT') $dbConfig['port'] = $value;
            if ($key === 'DB_USER') $dbConfig['user'] = $value;
            if ($key === 'DB_PASSWORD') $dbConfig['password'] = $value;
            if ($key === 'DB_NAME') $dbConfig['database'] = $value;
        }
    }
}

$baseUrl = 'https://www.t-imoexo.com';

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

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
    echo "<url>\n";
    echo "  <loc>$baseUrl{$page['url']}</loc>\n";
    echo "  <lastmod>{$page['lastmod']}</lastmod>\n";
    echo "  <changefreq>{$page['freq']}</changefreq>\n";
    echo "  <priority>{$page['priority']}</priority>\n";
    echo "</url>\n";
}

// Fetch blog posts from database
try {
    $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['database']};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    $stmt = $pdo->query("SELECT slug, updated_at, created_at FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC");
    $blogs = $stmt->fetchAll();
    
    foreach ($blogs as $blog) {
        if (empty($blog['slug'])) continue;
        
        $lastmod = !empty($blog['updated_at']) ? $blog['updated_at'] : $blog['created_at'];
        $lastmodDate = date('Y-m-d', strtotime($lastmod));
        $safeSlug = htmlspecialchars($blog['slug'], ENT_XML1, 'UTF-8');
        
        echo "<url>\n";
        echo "  <loc>$baseUrl/blog-post/$safeSlug/</loc>\n";
        echo "  <lastmod>$lastmodDate</lastmod>\n";
        echo "  <changefreq>weekly</changefreq>\n";
        echo "  <priority>0.6</priority>\n";
        echo "</url>\n";
    }
} catch (Exception $e) {
    // Log error but still return valid XML with static pages
    error_log("Sitemap Error: " . $e->getMessage());
}

echo '</urlset>';
?>
