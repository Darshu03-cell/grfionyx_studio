# Grafionyx Studio - Installation & Setup Guide

## Quick Start (XAMPP)

### Step 1: Extract Files
1. Extract the project folder to `C:\xampp\htdocs\`
2. Your folder structure should be: `C:\xampp\htdocs\Grafionyx Studio\`

### Step 2: Start XAMPP Services
1. Open XAMPP Control Panel
2. Click "Start" for Apache and MySQL (if needed)
3. Verify Apache shows "Running" status

### Step 3: Access the Website
Open your browser and navigate to:
```
http://localhost/Grafionyx%20Studio/
```

## Initial Configuration

### 1. Update Email Configuration
**File**: `includes/process_contact.php` (Line 33)

Find this line:
```php
$to = 'info@grafionyx.com';
```

Replace with your email address:
```php
$to = 'your-email@example.com';
```

### 2. Update Configuration File
**File**: `config.php`

Update the following constants with your information:

```php
// Lines 9-11: Site Information
define('SITE_NAME', 'Grafionyx Studio');
define('SITE_URL', 'https://grafionyx.com');
define('SITE_DESCRIPTION', 'Your site description');

// Lines 16-19: Contact Information
define('CONTACT_EMAIL', 'your-email@example.com');
define('CONTACT_PHONE', '+1 (XXX) XXX-XXXX');
define('CONTACT_ADDRESS', '123 Your Street, City, State ZIP');
define('CONTACT_ADDRESS_FULL', '123 Your Street<br>City, State ZIP');

// Lines 22-23: Form Email Settings
define('CONTACT_FORM_TO_EMAIL', 'your-email@example.com');
define('CONTACT_FORM_FROM_EMAIL', 'noreply@yourdomain.com');
```

### 3. Update Social Media Links
**File**: `includes/footer.php`

Find the social links section and update:
```html
<li><a href="https://facebook.com/yourpage">f</a></li>
<li><a href="https://twitter.com/yourhandle">𝕏</a></li>
<li><a href="https://linkedin.com/company/yourcompany">in</a></li>
<li><a href="https://instagram.com/yourhandle">📷</a></li>
```

## Content Updates

### Update Services
Edit `index.php` and look for the "Services" section (around line 200).
Customize the service cards with your offerings:

```php
<div class="service-card">
    <div class="service-icon">🎨</div>
    <h3>Your Service Name</h3>
    <p>Your service description...</p>
    <ul>
        <li>✓ Feature 1</li>
        <li>✓ Feature 2</li>
    </ul>
</div>
```

### Update About Section
Edit the "About Us" section in `index.php` (around line 80):

```php
<h3>Who We Are</h3>
<p>Your company description...</p>
```

### Update Contact Information
Update the contact section with your details (around line 530):

```php
<div class="contact-item">
    <h4>📧 Email</h4>
    <p><a href="mailto:your-email@example.com">your-email@example.com</a></p>
</div>
```

## Customization Guide

### Change Color Scheme
**File**: `assets/css/style.css` (Lines 8-27)

Modify these color variables:

```css
:root {
    --primary-color: #1a1a2e;      /* Main dark color */
    --secondary-color: #16213e;    /* Lighter dark shade */
    --accent-color: #0f3460;       /* Accent color */
    --highlight-color: #e94560;    /* Call-to-action color */
    --light-bg: #f8f9fa;          /* Light background */
    --text-dark: #1a1a2e;         /* Dark text */
    --text-light: #666666;        /* Light text */
}
```

### Change Typography
Update font sizes and weights in the same `:root` section:

```css
--font-primary: 'Your Font', sans-serif;
--font-size-base: 16px;
--font-size-lg: 18px;
--font-size-xl: 20px;
```

### Adjust Spacing
Modify spacing variables:

```css
--spacing-lg: 24px;
--spacing-xl: 32px;
--spacing-xxl: 48px;
--spacing-3xl: 64px;
```

## Add Images

### Replace Placeholder Icons
The website currently uses emoji icons. To use image icons:

1. Create image files for each service (e.g., `digital-marketing.png`)
2. Place them in `assets/images/`
3. Update `index.php` to use image tags instead of emoji:

**Before**:
```html
<div class="service-icon">📊</div>
```

**After**:
```html
<div class="service-icon">
    <img src="/assets/images/digital-marketing.png" alt="Digital Marketing">
</div>
```

### Add Team Photos
Create a team section by:

1. Create team member images in `assets/images/team/`
2. Add new section in `index.php`
3. Display team photos with styling

## Enable Email Functionality

### Option 1: Local Testing
For local testing without actual email sending:

1. Install Mailtrap or similar service
2. Update email configuration in `includes/process_contact.php`
3. Use their SMTP settings

### Option 2: Production Server
For live deployment:

1. Ensure your hosting has mail() function enabled
2. Configure proper email address in `config.php`
3. Set up SPF/DKIM records for better deliverability
4. Test contact form before going live

## Performance Optimization

### For Production
1. Minify CSS:
   - Set `MINIFY_CSS = true` in `config.php`
   - Manually minify `assets/css/style.css`

2. Minify JavaScript:
   - Set `MINIFY_JS = true` in `config.php`
   - Manually minify `assets/js/script.js`

3. Optimize Images:
   - Convert images to WebP format
   - Compress PNG/JPG files
   - Use `ImageOptimizer` class from `includes/performance.php`

4. Enable Caching:
   - Set `CACHE_ENABLED = true` in `config.php`
   - Verify `.htaccess` is properly configured

### Test Page Speed
- Use Google PageSpeed Insights: https://pagespeed.web.dev/
- Use GTmetrix: https://gtmetrix.com/
- Monitor performance metrics

## SEO Configuration

### Update Sitemap
**File**: `sitemap.xml.php`

Update the base URL:
```php
$baseUrl = 'https://www.yourdomain.com';
```

### Configure robots.txt
**File**: `robots.txt`

Update if needed:
```
Sitemap: https://www.yourdomain.com/sitemap.xml
```

### Add Google Analytics
**File**: `config.php` (Line 184)

Add your Google Analytics ID:
```php
define('GOOGLE_ANALYTICS_ID', 'UA-XXXXXXXXX-X');
```

Then add to header template.

### Meta Tags
Update meta tags in `includes/header.php`:

```html
<meta name="description" content="Your page description">
<meta name="keywords" content="your, keywords, here">
```

## Mobile Responsiveness Check

Test on different devices:

1. **Mobile** (480px and below)
   - Check touch targets
   - Verify button sizes
   - Test navigation menu

2. **Tablet** (481px to 768px)
   - Verify layout adjustments
   - Check readability

3. **Desktop** (769px and above)
   - Verify full layout
   - Check hover effects

Use Chrome DevTools (F12) to test responsive design.

## Testing Checklist

- [ ] All links working
- [ ] Contact form submitting correctly
- [ ] Mobile responsive on all breakpoints
- [ ] Images loading properly
- [ ] Email notifications working
- [ ] Forms validating input
- [ ] Smooth scrolling working
- [ ] Animations smooth
- [ ] No console errors
- [ ] SEO meta tags present
- [ ] Page loads quickly
- [ ] Keyboard navigation working

## Troubleshooting

### Contact Form Not Working
1. Check browser console (F12) for errors
2. Verify `process_contact.php` path is correct
3. Check PHP error logs
4. Verify mail() function is available on server

### CSS/JS Not Loading
1. Check file paths are absolute (`/assets/css/style.css`)
2. Clear browser cache (Ctrl+Shift+Delete)
3. Verify `.htaccess` is in root directory
4. Check Apache mod_rewrite is enabled

### Email Not Sending
1. Verify SMTP configuration
2. Check mail server logs
3. Verify email address format is correct
4. Check spam folder for test emails

### Page Not Displaying
1. Verify PHP is installed
2. Check file permissions (644 for files, 755 for directories)
3. Check PHP error logs
4. Verify no syntax errors in PHP files

## Deployment Steps

### Before Going Live
1. [ ] Update all contact information
2. [ ] Configure email properly
3. [ ] Test all forms
4. [ ] Optimize images
5. [ ] Enable SSL/HTTPS
6. [ ] Set up backups
7. [ ] Configure CDN (optional)
8. [ ] Set up analytics
9. [ ] Configure monitoring
10. [ ] Create privacy policy page

### Domain & Hosting
1. Point domain to hosting server
2. Update `SITE_URL` in `config.php`
3. Update base URL in `.htaccess`
4. Update sitemap base URL
5. Set up SSL certificate

### After Deployment
1. Test all functionality on live server
2. Submit sitemap to Google Search Console
3. Monitor contact form submissions
4. Check page speed metrics
5. Monitor server logs
6. Set up email notifications

## Maintenance

### Regular Tasks
- Monitor contact form submissions
- Check error logs weekly
- Update content as needed
- Monitor security alerts
- Test backup/restore process

### Monthly Tasks
- Review analytics
- Check broken links
- Update service descriptions
- Monitor server performance

### Yearly Tasks
- Update SSL certificate
- Review security settings
- Plan new features
- Analyze user behavior

## Support & Resources

- PHP Documentation: https://www.php.net/docs.php
- CSS Reference: https://developer.mozilla.org/en-US/docs/Web/CSS
- JavaScript Guide: https://developer.mozilla.org/en-US/docs/Web/JavaScript
- SEO Best Practices: https://developers.google.com/search

## Next Steps

1. Customize your content
2. Test all functionality
3. Optimize images
4. Configure email
5. Set up analytics
6. Deploy to production
7. Monitor performance
8. Plan future enhancements

---

**Need Help?**
- Check README.md for feature details
- Review code comments for explanations
- Test in browser developer tools
- Check error logs for issues

Good luck with your Grafionyx Studio website! 🚀
