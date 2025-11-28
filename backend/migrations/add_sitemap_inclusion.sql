-- Add include_in_sitemap column to blog_posts table
-- This allows admins to control which blogs appear in sitemap.xml

ALTER TABLE blog_posts 
ADD COLUMN IF NOT EXISTS include_in_sitemap TINYINT(1) DEFAULT 1 AFTER status;

-- Update existing records to be included by default (backward compatibility)
UPDATE blog_posts SET include_in_sitemap = 1 WHERE include_in_sitemap IS NULL;

-- Add index for better query performance
CREATE INDEX IF NOT EXISTS idx_blog_sitemap ON blog_posts(include_in_sitemap);
