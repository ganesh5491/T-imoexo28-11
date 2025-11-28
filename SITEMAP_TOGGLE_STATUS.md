# Manual Sitemap Inclusion Toggle - Implementation Status

## ✅ Completed Work

### 1. Database Migration ✓
**File Created**: `backend/migrations/add_sitemap_inclusion.sql`

Adds `include_in_sitemap` column (TINYINT, default 1) to blog_posts table with backward compatibility.

### 2. Backend API Updates ✓
**File Modified**: `server/blogs-admin.php`

- ✅ POST endpoint: Accepts `include_in_sitemap`, defaults to 1
- ✅ PUT endpoint: Updates `include_in_sitemap`, defaults to 1
- ✅ GET endpoints: Automatically returns the field with blog data

### 3. Sitemap Generation Logic ✓
**File Modified**: `dist/sitemap.php`

Query now filters by both `status = 'published'` AND `include_in_sitemap = 1`

---

## ⚠️ Remaining Work: Frontend UI

### BlogEditor.tsx Challenges
The file `client/src/admin/pages/BlogEditor.tsx` has **pre-existing corruption** in the git repository (corrupted first line with invalid path string). This makes automated edits extremely difficult.

### Required Manual Changes

You'll need to manually edit `BlogEditor.tsx` to add the sitemap checkbox:

**1. Import Checkbox component** (after line 9):
```typescript
import { Checkbox } from '@/components/ui/checkbox';
```

**2. Add to BlogPost interface** (around line 22-35):
```typescript
interface BlogPost {
    // ... existing fields
    include_in_sitemap: boolean;
}
```

**3. Add to initial state** (around line 46-58):
```typescript
const [post, setPost] = useState<BlogPost>({
    // ... existing fields
    include_in_sitemap: true  // Default to included
});
```

**4. Add to loadPost handler** (around line 72-78):
```typescript
setPost({
    ...response.data,
    // ... existing fields
    include_in_sitemap: response.data.include_in_sitemap ?? true
});
```

**5. Add checkbox UI** (in Post Settings card, after line 350):
```tsx
<div className="flex items-center space-x-2 mt-4">
    <Checkbox
        id="include_in_sitemap"
        checked={post.include_in_sitemap}
        onCheckedChange={(checked) => 
            setPost({ ...post, include_in_sitemap: checked as boolean })
        }
    />
    <Label htmlFor="include_in_sitemap" className="text-sm font-normal cursor-pointer">
        Include in sitemap.xml
    </Label>
</div>
```

---

## 🧪 Testing Steps

Once the UI is added, test as follows:

### 1. Run Database Migration
```bash
# Apply migration to database
mysql -h 82.25.105.94 -u timoexo_db -p timoexo_db < backend/migrations/add_sitemap_inclusion.sql
```

### 2. Test Creating Blog (Included)
1. Create new blog post
2. Checkbox should be chacked by default
3. Publish blog
4. Check `/sitemap.xml` - blog should appear

### 3. Test Creating Blog (Excluded)
1. Create new blog post
2. Uncheck "Include in sitemap.xml"
3. Publish blog
4. Check `/sitemap.xml` - blog should NOT appear

### 4. Test Updating Existing Blog
1. Edit existing published blog
2. Toggle sitemap inclusion checkbox
3. Save
4. Verify `/sitemap.xml` updates accordingly

---

## 📋 Summary

**Backend (Complete)**: Database schema, API endpoints, and sitemap logic are all implemented and ready.

**Frontend (Manual Work Needed)**: Due to file corruption in BlogEditor.tsx, you'll need to manually add the 5 code snippets above.

Once the frontend changes are made, the feature will be fully functional!
