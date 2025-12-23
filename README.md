# Grafionyx Studio - Professional Digital Agency Website

A modern, fully responsive, and SEO-optimized website for a creative digital agency built with PHP, HTML, CSS, and JavaScript.

## Features

### 🎨 Design & Layout
- **Modern, Professional Design**: Clean and premium layout with strong typography
- **Fully Responsive**: Mobile-first design that works perfectly on all devices
- **Smooth Animations**: Subtle scroll animations and smooth transitions throughout
- **Minimal Color Palette**: Professional color scheme with strong visual hierarchy
- **Premium Components**: Rounded buttons, soft shadows, and interactive elements

### 🚀 Performance
- **Fast Loading**: Optimized CSS and JavaScript with lazy loading support
- **Gzip Compression**: Enabled for faster delivery
- **Browser Caching**: Intelligent caching strategy for static assets
- **SEO-Friendly**: Semantic HTML, proper meta tags, robots.txt, and sitemap support
- **Clean Code**: Well-organized, documented, and maintainable code

### 🔧 Technical Stack
- **Backend**: PHP 7.4+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript (No jQuery)
- **Architecture**: Component-based structure
- **Database**: Optional (Contact form can be extended)

### 📱 Sections Included
1. **Hero Section** - Eye-catching introduction with CTA buttons
2. **About Us** - Company information with stats
3. **Services** - 6 main service offerings with detailed descriptions
4. **Why Choose Us** - Key differentiators and features
5. **Contact Form** - Functional contact form with email integration
6. **Footer** - Links, social media, and company info

## Project Structure

```
Grafionyx Studio/
├── index.php                 # Main page
├── .htaccess                 # Apache configuration (SEO, security, caching)
├── robots.txt                # Search engine crawling rules
├── includes/
│   ├── header.php           # Header component
│   ├── footer.php           # Footer component
│   └── process_contact.php  # Contact form handler
├── assets/
│   ├── css/
│   │   └── style.css        # Main stylesheet (2000+ lines)
│   ├── js/
│   │   └── script.js        # JavaScript functionality
│   └── images/              # Image assets (for future use)
└── logs/                     # Contact form submissions log (auto-created)
```

## Installation

### Requirements
- PHP 7.4 or higher
- Apache with mod_rewrite enabled
- Modern web browser

### Setup Steps

1. **Download/Clone the Project**
   ```bash
   git clone https://github.com/yourusername/grafionyx-studio.git
   cd "Grafionyx Studio"
   ```

2. **Local Development (XAMPP)**
   - Place the folder in `htdocs` directory
   - Access via `http://localhost/Grafionyx%20Studio/`

3. **Configure Contact Form**
   - Edit `includes/process_contact.php`
   - Change email address on line 33:
   ```php
   $to = 'your-email@example.com';
   ```

4. **Update Content**
   - Edit `index.php` to customize sections
   - Update contact information in footer
   - Modify service descriptions as needed

5. **Add Images**
   - Replace placeholder icons with your images
   - Add images to `assets/images/` directory
   - Update image paths in `index.php`

## Configuration

### Contact Form Email
The contact form sends emails to the configured address. To enable email functionality:

1. Ensure your server has mail functionality enabled
2. Update the `$to` variable in `includes/process_contact.php`
3. (Optional) Update the `$from` variable for sender address

### Social Media Links
Update footer social links in `includes/footer.php`:
```php
<a href="https://facebook.com/yourpage">f</a>
<a href="https://twitter.com/yourhandle">𝕏</a>
<a href="https://linkedin.com/company/yourcompany">in</a>
<a href="https://instagram.com/yourhandle">📷</a>
```

## Customization

### Colors
Edit CSS variables in `assets/css/style.css` (lines 8-27):
```css
:root {
    --primary-color: #1a1a2e;
    --secondary-color: #16213e;
    --highlight-color: #e94560;
    /* ... more colors ... */
}
```

### Typography
Modify font sizes and weights in the `:root` section

### Spacing
Adjust padding and margins using CSS variables

## Features Explained

### Responsive Design
- Mobile-first approach
- Breakpoints: 768px (tablet) and 480px (mobile)
- Flexible grid layouts with CSS Grid and Flexbox

### Animations
- Fade-in animations on scroll
- Smooth button hover effects
- Number counter animations
- Ripple effect on buttons

### Form Validation
- Client-side validation with JavaScript
- Server-side validation in PHP
- Email format verification
- Message length validation

### Security
- XSS protection through HTML escaping
- CSRF protection ready (can be implemented)
- SQL injection prevention
- Sensitive file access blocking via `.htaccess`

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance Optimization

1. **CSS**: Minify in production
2. **JavaScript**: Minify and defer loading in production
3. **Images**: Use WebP format with fallbacks
4. **Caching**: Leverage browser caching via `.htaccess`
5. **Compression**: Enable Gzip compression
6. **CDN**: Serve static assets from CDN in production

## SEO Best Practices Implemented

✓ Semantic HTML structure
✓ Proper heading hierarchy (H1, H2, H3)
✓ Meta tags (description, keywords, OG tags)
✓ Mobile-responsive design
✓ Fast page load time
✓ SSL/HTTPS ready
✓ robots.txt file
✓ Structured data ready
✓ Accessibility features (ARIA labels, keyboard navigation)
✓ Sitemap ready

## Accessibility Features

- ARIA labels on form inputs
- Proper heading hierarchy
- Color contrast compliance
- Keyboard navigation support
- Focus visible indicators
- Alt text support for images
- Semantic HTML elements

## Maintenance

### Regular Tasks
- Monitor contact form submissions in `logs/contact_submissions.log`
- Update service descriptions as needed
- Keep portfolio/case studies current
- Monitor SEO performance
- Test across browsers regularly

### Updates
- Keep PHP updated for security
- Review and update dependencies
- Monitor email deliverability
- Check broken links periodically

## Deployment Checklist

- [ ] Update all email addresses
- [ ] Replace placeholder images
- [ ] Update company contact information
- [ ] Configure SSL/HTTPS
- [ ] Enable mod_rewrite in Apache
- [ ] Set up email notifications
- [ ] Configure backup strategy
- [ ] Set up monitoring/analytics
- [ ] Test contact form thoroughly
- [ ] Check mobile responsiveness
- [ ] Verify all links work
- [ ] Set up favicon
- [ ] Configure analytics (Google Analytics, etc.)

## Troubleshooting

### Blank Page
- Check if PHP is enabled
- Verify file permissions
- Check error logs

### Contact Form Not Working
- Verify `process_contact.php` is accessible
- Check mail server configuration
- Ensure email address is valid
- Check browser console for JavaScript errors

### Images Not Loading
- Verify image paths are correct
- Check image file permissions
- Ensure images exist in `assets/images/`

### .htaccess Not Working
- Enable mod_rewrite in Apache
- Verify `.htaccess` is in root directory
- Check Apache configuration

## Future Enhancements

- Blog section with CMS integration
- Portfolio/case studies page
- Team members showcase
- Testimonials carousel
- Newsletter signup
- Payment integration (services booking)
- Multi-language support
- Dark mode toggle
- Live chat integration

## License

This project is available under the MIT License. Feel free to use, modify, and distribute as needed.

## Support

For issues, questions, or suggestions:
- Email: info@grafionyx.com
- Website: https://grafionyx.com

## Credits

Designed and developed for Grafionyx Studio - Creative Digital Agency
Built with attention to detail, performance, and user experience.

---

**Version**: 1.0.0
**Last Updated**: December 2024
**Created for**: Grafionyx Studio

Enjoy your professional digital presence! 🚀
