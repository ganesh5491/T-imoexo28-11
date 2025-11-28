# Sitemap Auto-Regeneration Setup

## Files Location (cPanel public_html)
- `regenerate-sitemap.php` - Main sitemap regenerator (root level)
- `sitemap.xml` - Generated sitemap file (auto-created)
- `.htaccess` - Configured to route requests

## How It Works

### The Process:
1. **Admin publishes a blog** → status set to 'published'
2. **Call regenerate function** → Loops through ALL published blogs in database
3. **Creates array of blogs** → Stores all blog URLs with metadata
4. **Generates XML** → Formats each blog entry as:
   ```xml
   <url>
   <loc>https://www.t-imoexo.com/blog-post/slug/</loc>
   <lastmod>2025-11-27</lastmod>
   <changefreq>weekly</changefreq>
   <priority>0.6</priority>
   </url>
   ```
5. **Writes to file** → Saves to `sitemap.xml` in public_html root

## Integration Methods

### Option A: Call from Blog Publishing Code
In your `server/blogs-admin.php` (after successfully publishing a blog):

```php
// After INSERT query succeeds
if ($status === 'published') {
    require_once __DIR__ . '/../regenerate-sitemap.php';
    regenerateSitemap();
}
```

### Option B: API Endpoint Call
From your frontend/admin JavaScript:

```javascript
// After blog is saved
fetch('/regenerate-sitemap.php?action=regenerate', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: '' // No body needed unless using security token
})
.then(res => res.json())
.then(data => console.log(data.message))
```

### Option C: Manual Call
Via cURL or direct POST request:

```bash
curl -X POST "https://www.t-imoexo.com/regenerate-sitemap.php?action=regenerate"
```

## Security (Optional)

To add security token validation, uncomment in `regenerate-sitemap.php`:

```php
$requiredToken = 'your_secret_regenerate_token';
if (!isset($_POST['token']) || $_POST['token'] !== $requiredToken) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}
```

Then call with token:

```javascript
fetch('/regenerate-sitemap.php?action=regenerate', {
    method: 'POST',
    body: new URLSearchParams({token: 'your_secret_regenerate_token'})
})
```

## Features

✅ **FOR LOOP** - Loops through all published blogs  
✅ **ARRAY** - Stores all blogs in array structure  
✅ **AUTOMATIC** - No manual file editing needed  
✅ **XML FORMAT** - Generates proper sitemap XML  
✅ **DYNAMIC** - Always reflects latest blog data  

## Testing

1. Visit `https://www.t-imoexo.com/regenerate-sitemap.php` (GET request)
   - Should show: `{"status":"online",...}`

2. Check sitemap at `https://www.t-imoexo.com/sitemap.xml`
   - Should display XML with all blogs

3. Add a new blog with status='published'
   - Call regenerate function
   - New blog appears in sitemap.xml

## Troubleshooting

If sitemap not updating:
1. Check file permissions on `sitemap.xml` (644 or 755)
2. Verify database connection in `.env`
3. Check cPanel error logs: `/logs/access_log` and `/logs/error_log`
4. Ensure `regenerate-sitemap.php` is executable

## Files to Deploy to cPanel public_html

```
public_html/
├── regenerate-sitemap.php     ← Deploy this
├── sitemap.xml                ← Auto-generated
├── .htaccess                  ← Already configured
├── .env                       ← Database credentials
└── server/
    └── blogs-admin.php        ← Update this to call regenerateSitemap()
```
