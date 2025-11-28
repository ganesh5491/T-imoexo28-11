# 🚀 cPanel Deployment Guide - Sitemap Toggle Feature

To ensure everything works **perfectly** on your live cPanel site, follow this exact checklist.

## Phase 1: Local Preparation (Do this on your PC)

### 1. Fix the Frontend Code
You **MUST** manually update `client/src/admin/pages/BlogEditor.tsx` first.
- Open `BLOG_EDITOR_MANUAL_UPDATES.md`
- Apply the 5 changes listed there
- This adds the checkbox to the UI

### 2. Build the Project
Once the code is fixed, create the production build:
```bash
npm run build
```
*This updates the `dist` folder with your new UI changes.*

---

## Phase 2: cPanel Database (Do this on cPanel)

### 1. Open phpMyAdmin
- Log into cPanel
- Click **phpMyAdmin**
- Select your database (`timoexo_db` or similar)

### 2. Run Migration SQL
- Click the **SQL** tab
- Copy & Paste this code:
```sql
ALTER TABLE blog_posts ADD COLUMN IF NOT EXISTS include_in_sitemap TINYINT(1) DEFAULT 1 AFTER status;
UPDATE blog_posts SET include_in_sitemap = 1 WHERE include_in_sitemap IS NULL;
CREATE INDEX IF NOT EXISTS idx_blog_sitemap ON blog_posts(include_in_sitemap);
```
- Click **Go**

---

## Phase 3: File Uploads (Do this in File Manager)

### 1. Upload Backend Files
Go to your backend folder (e.g., `public_html/server` or wherever your API lives):
- Upload/Replace: `server/blogs-admin.php`
- *This enables saving the sitemap setting.*

### 2. Upload Frontend Files
Go to your public folder (e.g., `public_html`):
- Upload/Replace: `dist/sitemap.php`
- *This enables the sitemap logic.*
- Upload/Replace: **ALL files** from your local `dist` folder
- *This updates the admin panel UI.*

---

## Phase 4: Final Verification

1. **Login to Admin Panel** on your live site.
2. **Create/Edit a Blog Post**.
3. Verify you see the **"Include in sitemap.xml"** checkbox.
4. **Toggle it** and save.
5. Check `https://www.t-imoexo.com/sitemap.xml` to see if the blog appears/disappears.

## ⚠️ Common Pitfalls
- **Forgot to Build**: If you don't run `npm run build`, the live site won't show the checkbox.
- **Forgot Database**: If you don't run the SQL, saving will fail or do nothing.
- **Browser Cache**: If you don't see changes, do a Hard Refresh (Ctrl+F5).