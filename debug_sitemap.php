<?php
// debug_sitemap.php
// Upload this to your cPanel root (public_html) or server folder and access it via browser.

header('Content-Type: text/plain');

echo "=== Sitemap Debugger ===\n\n";

// 1. Try to include db_config.php
$paths = [
    __DIR__ . '/server/db_config.php',
    __DIR__ . '/db_config.php'
];

$dbLoaded = false;
foreach ($paths as $path) {
    if (file_exists($path)) {
        echo "Found db_config.php at: $path\n";
        require_once $path;
        $dbLoaded = true;
        break;
    }
}

if (!$dbLoaded) {
    die("ERROR: Could not find db_config.php in " . implode(', ', $paths));
}

// 2. Connect to Database
try {
    $pdo = getDbConnection();
    echo "Database connection successful.\n\n";
} catch (Exception $e) {
    die("ERROR: Database connection failed: " . $e->getMessage());
}

// 3. Check Table Schema
echo "Checking 'blog_posts' table schema...\n";
try {
    $stmt = $pdo->query("DESCRIBE blog_posts");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (in_array('include_in_sitemap', $columns)) {
        echo "[OK] Column 'include_in_sitemap' exists.\n";
    } else {
        echo "[FAIL] Column 'include_in_sitemap' DOES NOT exist!\n";
        echo "ACTION REQUIRED: You must run the migration to add this column.\n";
    }
} catch (Exception $e) {
    echo "ERROR checking schema: " . $e->getMessage() . "\n";
}

echo "\n";

// 4. Check Recent Blog Posts
echo "Checking recent blog posts (Limit 5)...\n";
echo sprintf("%-5s | %-30s | %-10s | %-20s\n", "ID", "Title", "Status", "Include in Sitemap");
echo str_repeat("-", 75) . "\n";

try {
    // Try to select include_in_sitemap. If column missing, this will fail.
    $query = "SELECT id, title, status, include_in_sitemap FROM blog_posts ORDER BY updated_at DESC LIMIT 5";
    $stmt = $pdo->query($query);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($posts as $post) {
        $title = (strlen($post['title']) > 27) ? substr($post['title'], 0, 27) . '...' : $post['title'];
        echo sprintf(
            "%-5d | %-30s | %-10s | %-20s\n", 
            $post['id'], 
            $title, 
            $post['status'], 
            $post['include_in_sitemap']
        );
    }
} catch (Exception $e) {
    echo "ERROR fetching posts: " . $e->getMessage() . "\n";
    echo "This likely confirms the column is missing.\n";
}

echo "\n=== End Debug ===\n";
