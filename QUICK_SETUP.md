# Quick Setup Guide - Manual Steps

## Step 1: Database Migration (Choose ONE method)

### Option A: Direct SQL Copy-Paste (Easiest)
1. **Copy this SQL** (all 3 commands):
```sql
ALTER TABLE blog_posts ADD COLUMN IF NOT EXISTS include_in_sitemap TINYINT(1) DEFAULT 1 AFTER status;
UPDATE blog_posts SET include_in_sitemap = 1 WHERE include_in_sitemap IS NULL;
CREATE INDEX IF NOT EXISTS idx_blog_sitemap ON blog_posts(include_in_sitemap);
```

2. **Paste in phpMyAdmin**:
   - Log into phpMyAdmin at your hosting panel
   - Select database `timoexo_db`
   - Click "SQL" tab
   - Paste the SQL above
   - Click "Go"

### Option B: Using File Upload (if you have SSH access)
```bash
# Upload the file first, then:
mysql -h 82.25.105.94 -u timoexo_db -p timoexo_db < add_sitemap_inclusion.sql
# Password: Cybaem@000
```

### Option C: Using PHP Script (if no direct access)
I can create a PHP script that runs the migration for you.

---

## Step 2: Update BlogEditor.tsx

Open `client/src/admin/pages/BlogEditor.tsx` and make these 5 changes:

### Change 1: Add Import (around line 9-10)
**Find this line:**
```typescript
import { Badge } from '@/components/ui/badge';
```

**Add this line right after it:**
```typescript
import { Checkbox } from '@/components/ui/checkbox';
```

### Change 2: Update Interface (around line 22-35)
**Find:**
```typescript
interface BlogPost {
    id?: number;
    title: string;
    excerpt: string;
    content: string;
    status: 'published' | 'draft';
    type: string;
    author: string;
    featured_image: string;
    tags: string;
    author_title: string;
    author_linkedin: string;
    author_photo: string;
}
```

**Change the last line to:**
```typescript
    author_photo: string;
    include_in_sitemap: boolean;
}
```

### Change 3: Update Initial State (around line 46-58)
**Find:**
```typescript
const [post, setPost] = useState<BlogPost>({
    title: '',
    excerpt: '',
    content: '',
    status: 'draft',
    type: 'Blog Post',
    author: '',
    featured_image: '',
    tags: '',
    author_title: '',
    author_linkedin: '',
    author_photo: ''
});
```

**Change the last line to:**
```typescript
    author_photo: '',
    include_in_sitemap: true
});
```

### Change 4: Update Load Handler (around line 72-78)
**Find:**
```typescript
setPost({
    ...response.data,
    tags: response.data.tags || '',
    author_title: response.data.author_title || '',
    author_linkedin: response.data.author_linkedin || '',
    author_photo: response.data.author_photo || ''
});
```

**Change the last line to:**
```typescript
    author_photo: response.data.author_photo || '',
    include_in_sitemap: response.data.include_in_sitemap ?? true
});
```

### Change 5: Add Checkbox UI (around line 348-350)
**Find this section** (in the "Post Settings" card, after Featured Image):
```typescript
                            <div>
                                <Label htmlFor="featured_image">Featured Image URL</Label>
                                <Input
                                    id="featured_image"
                                    value={post.featured_image}
                                    onChange={(e) => setPost({ ...post, featured_image: e.target.value })}
                                    placeholder="https://example.com/image.jpg"
                                    className="mt-1"
                                />
                            </div>
                        </CardContent>
                    </Card>
```

**Add this BEFORE `</CardContent>`:**
```typescript
                            <div className="flex items-center space-x-2 mt-4">
                                <Checkbox
                                    id="include_in_sitemap"
                                    checked={post.include_in_sitemap}
                                    onCheckedChange={(checked) => 
                                        setPost({ ...post, include_in_sitemap: checked as boolean })
                                    }
                                />
                                <Label 
                                    htmlFor="include_in_sitemap" 
                                    className="text-sm font-normal cursor-pointer"
                                >
                                    Include in sitemap.xml
                                </Label>
                            </div>
```

Save the file after all changes!

---

## Verification

After completing both steps:

1. **Restart dev server** (if running)
2. **Go to Admin → Content → Create New Post**
3. **You should see**: "Include in sitemap.xml" checkbox
4. **It should be**: Checked by default
5. **Test**: Create blog → Check `/sitemap.xml` → Should appear

---

## Need Help?

If you get stuck, let me know which step and I'll provide more specific guidance!
