# Image Copy Instructions

## Overview
This setup does NOT use symbolic links (disabled for shared hosting compatibility). All images must be physically copied to the `public/web/images/` directory.

## Steps to Copy Images

### 1. Locate Your Legacy Images
Find your legacy Laravel setup's `public/web/images/` directory. This is typically located at:
- Legacy Laravel: `[legacy-path]/public/web/images/`
- Or from your production server: `public/web/images/`

### 2. Copy All Images
Copy ALL images from the legacy `public/web/images/` directory to:
```
triumfous12/public/web/images/
```

### 3. Required Images List
See `REQUIRED_IMAGES.md` for a complete list of all required images.

### 4. Verify Image Permissions
After copying, ensure images are readable by the web server:
```bash
# Linux/Mac
chmod 644 triumfous12/public/web/images/*

# Windows (if using WSL or similar)
# Images should be readable by default
```

### 5. Test Image Loading
After copying images, test by visiting:
- Home page: Should show carousel images, hero icons, and section images
- Services page: Should show service icons (srv1.webp - srv6.webp)
- Testimonials page: Should show client logos
- Header: Should show logo and mail icon

## Important Notes

1. **No Symbolic Links**: The `config/filesystems.php` has been updated to disable symbolic links
2. **Case Sensitive**: Image filenames are case-sensitive. Ensure exact matches
3. **All Images Required**: Copy ALL images from legacy setup, not just the listed ones
4. **Subdirectories**: If legacy setup has subdirectories in `web/images/`, maintain the same structure

## Quick Copy Command

### Windows PowerShell:
```powershell
# From the project root
Copy-Item -Path "[legacy-path]\public\web\images\*" -Destination "triumfous12\public\web\images\" -Recurse -Force
```

### Linux/Mac:
```bash
# From the project root
cp -r [legacy-path]/public/web/images/* triumfous12/public/web/images/
```

## Verification

After copying, verify images exist:
```bash
# Check if key images exist
ls triumfous12/public/web/images/logo.webp
ls triumfous12/public/web/images/booth-design-banner.webp
ls triumfous12/public/web/images/menu.png
```

If these files exist, the copy was successful.

