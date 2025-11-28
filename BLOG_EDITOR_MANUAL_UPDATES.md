# BlogEditor.tsx Manual Update Instructions

Due to file corruption issues, please manually add the following changes to `client/src/admin/pages/BlogEditor.tsx`:

## 1. Add Checkbox Import (Line ~10)
After the Badge import, add:
```typescript
import { Checkbox } from '@/components/ui/checkbox';
```

## 2. Update BlogPost Interface (Line ~22-35)
Add the new field:
```typescript
interface BlogPost {
    // ... existing fields ...
    author_photo: string;
    include_in_sitemap: boolean;  // ADD THIS LINE
}
```

## 3. Update Initial State (Line ~46-58)
Add to the initial state object:
```typescript
const [post, setPost] = useState<BlogPost>({
    // ... existing fields ...
    author_photo: '',
    include_in_sitemap: true  // ADD THIS LINE
});
```

## 4. Update loadPost Function (Line ~72-78)
Add to the setPost call:
```typescript
setPost({
    ...response.data,
    tags: response.data.tags || '',
    author_title: response.data.author_title || '',
    author_linkedin: response.data.author_linkedin || '',
    author_photo: response.data.author_photo || '',
    include_in_sitemap: response.data.include_in_sitemap ?? true  // ADD THIS LINE
});
```

## 5. Add Checkbox UI (Line ~350, in Post Settings Card)
After the Featured Image input, add:
```tsx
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

Save the file after making these changes.
