# Sitemap Toggle Feature - Testing Guide

## ✅ Implementation Completed

### Database
- ✅ Migration file created: `backend/migrations/add_sitemap_inclusion.sql`
- ✅ Column added: `include_in_sitemap` (TINYINT, default 1)
- ✅ Index created for performance

### Backend API
- ✅ `server/blogs-admin.php` - POST endpoint updated
- ✅ `server/blogs-admin.php` - PUT endpoint updated  
- ✅ Both endpoints default to `1` (included in sitemap)

### Sitemap Logic
- ✅ `dist/sitemap.php` - Query filters by `include_in_sitemap = 1`

### Frontend UI
- ⚠️ Manual update required - See `BLOG_EDITOR_MANUAL_UPDATES.md`

---

## 🧪 Testing Instructions

### Prerequisites
1. ✅ Database migration has been applied
2. ⚠️ Complete manual updates to BlogEditor.tsx (see BLOG_EDITOR_MANUAL_UPDATES.md)
3. Restart development server if running

### Test 1: Create New Blog (Included in Sitemap)
1. Go to Admin → Content → Create New Post
2. Fill in required fields (Title, Content)
3. **Verify**: "Include in sitemap.xml" checkbox should be **CHECKED** by default
4. Set status to "Published"
5. Click "Publish"
6. Visit `/sitemap.xml`
7. **Expected**: New blog URL should appear in sitemap

### Test 2: Create New Blog (Excluded from Sitemap)
1. Go to Admin → Content → Create New Post
2. Fill in required fields (Title, Content)
3. **UNCHECK**: "Include in sitemap.xml" checkbox
4. Set status to "Published"
5. Click "Publish"
6. Visit `/sitemap.xml`
7. **Expected**: New blog URL should NOT appear in sitemap

### Test 3: Edit Existing Blog (Toggle Inclusion)
1. Go to Admin → Content
2. Edit an existing published blog
3. **Verify**: Checkbox shows current sitemap inclusion status
4. Toggle the checkbox (check/uncheck)
5. Click "Update"
6. Visit `/sitemap.xml`
7. **Expected**: Sitemap should reflect the change

### Test 4: Draft Blog (Not in Sitemap)
1. Create a blog with checkbox CHECKED
2. **Keep status as "Draft"**
3. Save the blog
4. Visit `/sitemap.xml`
5. **Expected**: Draft blog should NOT appear (only published blogs appear)

### Test 5: Backend API Validation
Test via Postman or browser DevTools:

**Create Blog with Sitemap Inclusion:**
```json
POST /server/blogs-admin.php
{
  "title": "Test Blog",
  "content": "Test content",
  "status": "published",
  "include_in_sitemap": true
}
```
**Expected**: Blog created with `include_in_sitemap = 1`

**Create Blog without Sitemap Inclusion:**
```json
POST /server/blogs-admin.php
{
  "title": "Test Blog 2",
  "content": "Test content",
  "status": "published",
  "include_in_sitemap": false
}
```
**Expected**: Blog created with `include_in_sitemap = 0`

### Test 6: Database Verification
Run this SQL query:
```sql
SELECT id, title, status, include_in_sitemap 
FROM blog_posts 
ORDER BY created_at DESC 
LIMIT 10;
```
**Expected**: All blogs should have `include_in_sitemap` column (1 or 0)

### Test 7: Sitemap.xml Format Validation
1. Visit `/sitemap.xml`
2. **Verify** format for each blog entry:
```xml
<url>
  <loc>https://www.t-imoexo.com/blog-post/{slug}/</loc>
  <lastmod>2025-11-27</lastmod>
  <changefreq>weekly</changefreq>
  <priority>0.6</priority>
</url>
```

---

## 🐛 Troubleshooting

### Issue: Checkbox not appearing
- Ensure manual updates to BlogEditor.tsx are complete
- Check browser console for errors
- Verify Checkbox component is imported

### Issue: All blogs missing from sitemap
- Check database: `SELECT * FROM blog_posts WHERE status='published' AND include_in_sitemap=1;`
- Verify sitemap.php query syntax
- Check PHP error logs

### Issue: Toggle not saving
- Open browser DevTools → Network tab
- Check PUT request payload includes `include_in_sitemap`
- Verify backend receives and saves the value

---

## ✅ Success Criteria

All tests should pass:
- [  ] New blogs default to included in sitemap
- [  ] Unchecking excludes blog from sitemap
- [  ] Existing blogs show current inclusion status
- [  ] Toggling updates sitemap.xml correctly
- [  ] Draft blogs never appear in sitemap
- [  ] Published + included blogs appear in sitemap
- [  ] Published + excluded blogs don't appear in sitemap

---

## 📝 Notes

- Existing blogs **default to included** (backward compatible)
- Only **published** blogs with `include_in_sitemap = 1` appear
- Sitemap updates are **immediate** (dynamic PHP generation)
- No caching - every request generates fresh sitemap
