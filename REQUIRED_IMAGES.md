# Required Images for Frontend Pages

This document lists all images that need to be copied to `public/web/images/` directory.

## Static Images (Required)

### Header & Navigation
- `logo.webp` - Main logo (115x60)
- `mailicon.webp` - Email icon (36x17)
- `menu.png` - Mobile menu icon (30x30)

### Carousel/Banner Images
- `booth-design-banner.webp` - Carousel slide 1 (1920x813)
- `custom-booth-design-banner.webp` - Carousel slide 2 (1920x813)
- `trade-show-booth-banner.webp` - Carousel slide 3 (1354x573)

### Services Page
- `srv1.webp` - Service icon 1 (75x75)
- `srv2.webp` - Service icon 2 (75x75)
- `srv3.webp` - Service icon 3 (75x75)
- `srv4.webp` - Service icon 4 (75x75)
- `srv5.webp` - Service icon 5 (75x75)
- `srv6.webp` - Service icon 6 (75x75)

### Testimonials Page
- `vidya-herbe-logo.webp` - Client logo
- `Netgear-Logo.webp` - Client logo
- `Hangcha.webp` - Client logo
- `New-chef.webp` - Client logo
- `Plum.webp` - Client logo
- `trustpilot-test.webp` - Trustpilot review image
- `Google-Review.webp` - Google review image

### Thank You Page
- `thanks.png` - Thank you image

### Email Templates
- `logo-mailer2.png` - Email template logo

### Home Page
- `newtradeshowbooth.jpg` - Trade show booth image (1000x760)

### Home Page - Hero Section Icons
- `industry.webp` - Industry icon (45x45)
- `projects.webp` - Projects icon (45x45)
- `clients.webp` - Clients icon (45x45)
- `support.webp` - Support icon (45x45)
- `continent.webp` - Continent icon (45x45)

### Home Page - Section Images (From API Content)
- `booth-design-with-hanging.webp` - Custom exhibits section image (1280x913)
- `boothnew.webp` - Rentals section image
- `double decker exhibition stand design.webp` - Double decker section image (1164x800)
- `pavilion-exhibition-stand-builder.webp` - Country pavilion section image (1440x800)

## CSS Background Images

These are referenced in CSS files and should be in `public/web/images/`:
- `bgtopn.webp` - Banner background
- `modular-stand.webp` - Exhibition stand background
- `threeddesign.webp` - 3D design background
- `contact.webp` - Contact page background
- `icon-zoom-white.png` - Portfolio zoom icon
- `tell-us-your-requirements.webp` - Requirements section background
- `arrowdon.png` - Arrow icon
- `ds.png` - Background image
- `connect.webp` - Connect section background
- `d.png` - Background image
- `testimonial-users-bg.webp` - Testimonials background

## Instructions

1. Copy all listed images from your legacy setup to `triumfous12/public/web/images/`
2. Ensure all images maintain their original filenames (case-sensitive)
3. Verify image permissions are set correctly (readable by web server)
4. Test image loading by visiting pages that use these images

## Image Sources

Images should be copied from:
- Legacy Laravel setup: `public/web/images/` directory
- Or from the production server's `public/web/images/` directory
- Or from the Next.js setup if they're stored there

