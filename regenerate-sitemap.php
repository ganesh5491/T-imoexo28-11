<?php
/**
 * Sitemap Generator - Regenerates sitemap.xml file
 * Deploy this file to: public_html/regenerate-sitemap.php
 * 
 * For cPanel deployment - this file stays in public_html root
 */

function regenerateSitemap() {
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
        $xml .= "  <loc>$baseUrl{$page['url']}</loc>\n";
        $xml .= "  <lastmod>{$page['lastmod']}</lastmod>\n";
        $xml .= "  <changefreq>{$page['freq']}</changefreq>\n";
        $xml .= "  <priority>{$page['priority']}</priority>\n";
        $xml .= "</url>\n";
    }

    // Fetch blog posts from database
    try {
        $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['database']};charset=utf8mb4";
        $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        
        // Query loops through all published blogs and stores in array
        $stmt = $pdo->query("SELECT slug, updated_at, created_at FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC");
        $blogs = $stmt->fetchAll(); // ← ARRAY of all published blogs

        // FOR LOOP through array of blogs
        foreach ($blogs as $blog) {
            if (empty($blog['slug'])) continue;
            
            $lastmod = !empty($blog['updated_at']) ? $blog['updated_at'] : $blog['created_at'];
            $lastmodDate = date('Y-m-d', strtotime($lastmod));
            $safeSlug = htmlspecialchars($blog['slug'], ENT_XML1, 'UTF-8');
            
            // Build XML entry for each blog in proper format
            $xml .= "<url>\n";
            $xml .= "  <loc>$baseUrl/blog-post/$safeSlug/</loc>\n";
            $xml .= "  <lastmod>$lastmodDate</lastmod>\n";
            $xml .= "  <changefreq>weekly</changefreq>\n";
            $xml .= "  <priority>0.6</priority>\n";
            $xml .= "</url>\n";
        }
    } catch (Exception $e) {
        error_log("Sitemap Regeneration Error: " . $e->getMessage());
        return false;
    }

    $xml .= '</urlset>';

    // Write sitemap.xml to public_html root
    $sitemapPath = __DIR__ . '/sitemap.xml';
    if (file_put_contents($sitemapPath, $xml) === false) {
        error_log("Failed to write sitemap.xml");
        return false;
    }

    error_log("Sitemap regenerated successfully at: $sitemapPath");
    return true;
}

// Handle API requests to regenerate sitemap
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'regenerate') {
    header('Content-Type: application/json');
    
    // OPTIONAL: Uncomment below for security token validation
    // $requiredToken = 'your_secret_regenerate_token';
    // if (!isset($_POST['token']) || $_POST['token'] !== $requiredToken) {
    //     http_response_code(403);
    //     echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    //     exit;
    // }
    
    $result = regenerateSitemap();
    echo json_encode([
        'success' => $result,
        'message' => $result ? 'Sitemap regenerated successfully' : 'Failed to regenerate sitemap'
    ]);
    exit;
}

// If accessed directly, show status
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'online',
        'message' => 'Sitemap regenerator is ready. POST to this file with ?action=regenerate to regenerate sitemap.xml'
    ]);
    exit;
}
?>
