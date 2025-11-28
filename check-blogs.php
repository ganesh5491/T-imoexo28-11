<?php
/**
 * Blog Database Inspector
 * Check what blogs are in the database and their status
 */

$dbConfig = [
    'host' => '82.25.105.94',
    'port' => 3306,
    'user' => 'timoexo_db',
    'password' => 'Cybaem@000',
    'database' => 'timoexo_db'
];

echo "<h1>Blog Database Inspector</h1>";
echo "<hr>";

try {
    $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['database']};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    // Get ALL blogs
    $stmt = $pdo->query("SELECT id, title, slug, status, created_at, updated_at FROM blog_posts ORDER BY created_at DESC");
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>All Blogs in Database (" . count($blogs) . " total):</h2>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #333; color: white;'>";
    echo "<th>ID</th><th>Title</th><th>Slug</th><th>Status</th><th>Created</th><th>In Sitemap?</th>";
    echo "</tr>";
    
    foreach ($blogs as $blog) {
        $statusColor = $blog['status'] === 'published' ? '#90EE90' : '#FFB6C6';
        $inSitemap = $blog['status'] === 'published' ? '✅ YES' : '❌ NO (Draft)';
        
        echo "<tr style='background: $statusColor;'>";
        echo "<td><strong>{$blog['id']}</strong></td>";
        echo "<td>{$blog['title']}</td>";
        echo "<td><code>{$blog['slug']}</code></td>";
        echo "<td><strong>{$blog['status']}</strong></td>";
        echo "<td>{$blog['created_at']}</td>";
        echo "<td>$inSitemap</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    // Count by status
    $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM blog_posts GROUP BY status");
    $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Statistics:</h2>";
    echo "<ul>";
    foreach ($stats as $stat) {
        echo "<li>{$stat['status']}: {$stat['count']} blogs</li>";
    }
    echo "</ul>";
    
    echo "<hr>";
    echo "<h2>Action Required:</h2>";
    echo "<p>1. Check if your new blog has <code>status = 'published'</code></p>";
    echo "<p>2. If status is 'draft', change it to 'published'</p>";
    echo "<p>3. Then run <a href='update-sitemap-now.php'><strong>update-sitemap-now.php</strong></a> to regenerate sitemap</p>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>❌ ERROR:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
