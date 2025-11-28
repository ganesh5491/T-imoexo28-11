# Quick Image Conversion Guide

Follow these steps to convert your PNG images to WebP format and achieve ~75-80% size reduction.

## Step 1: Convert Images Online

### Using CloudConvert (Recommended)

1. **Open**: https://cloudconvert.com/png-to-webp
2. **Click**: "Select Files" button
3. **Navigate to**: `D:\Cybaemtech\T-imoexo-17Nov-5pm\client\src\assets\`
4. **Select these 3 files**:
   - `hero-shipping.png`
   - `thumnail.png`
   - `thumnail1.png`
5. **Set Quality**: Click "Wrench" icon → Set quality to 85
6. **Click**: "Convert"
7. **Download**: All 3 WebP files
8. **Save**: Move the downloaded WebP files to `D:\Cybaemtech\T-imoexo-17Nov-5pm\client\src\assets\`

**Expected file sizes after conversion**:
- hero-shipping.webp: ~270 KB (was 1.36 MB) ✅
- thumnail.webp: ~270 KB (was 1.37 MB) ✅
- thumnail1.webp: ~270 KB (was 1.37 MB) ✅

**Total savings**: ~3.3 MB → ~800 KB

---

## Step 2: Code Changes (I'll do this for you)

Once you've converted and saved the WebP files, let me know and I'll update all the imports in your code automatically.

**Files that will be updated**:
- `client/src/pages/Home.tsx` - Update hero image import
- Any other files using these images

---

## Step 3: Verification

After conversion:
1. Run: `npm run dev`
2. Check that images load correctly
3. Run: `npm run build`
4. Run Lighthouse again
5. Expected performance: 26 → 60-75 ✅

---

## Quick Alternative: Squoosh

If CloudConvert doesn't work, use Google's Squoosh:

1. **Open**: https://squoosh.app/
2. **Drag and drop**: Each PNG file one by one
3. **Right panel**: Select "WebP" format
4. **Quality**: Set to 85
5. **Click**: Download icon (bottom right)
6. **Rename**: File will download as "result.webp" - rename to match original (e.g., hero-shipping.webp)

---

## Need Help?

Let me know when you've:
- ✅ Converted the 3 PNG files to WebP
- ✅ Saved them in `client/src/assets/`

I'll then update all the code imports for you automatically!
