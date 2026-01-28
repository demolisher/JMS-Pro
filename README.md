# Job Mediation System - Professional Platform

A professional job mediation platform connecting employers with job seekers securely and efficiently.

## Key Features

✅ **Three Distinct User Roles**
- **Admin Panel**: Manage requests, view users, oversee platform activity
- **Employer Dashboard**: Search job seekers, send interview requests, track status
- **Job Seeker Profile**: Complete profile, upload CV, receive opportunities

✅ **Secure Communication System**
- Contact info protected until admin approval
- All communication through platform
- Admin oversight of all interactions

✅ **Advanced Candidate Search**
- Filter by specialization, country, gender
- View detailed profiles with qualifications
- Send customized interview requests

✅ **Request Management Workflow**
- Status tracking: pending → under_review → contacted/rejected
- Admin notes and annotations
- Real-time status updates

✅ **Data Security**
- Bcrypt password hashing
- Session-based authentication (30-min timeout)
- SQL injection prevention (prepared statements)
- CSRF token protection
- File upload validation

## User Flow

### Job Seeker Path
Register → Complete Profile → Upload CV → Receive Requests → Track Status

### Employer Path
Register → Search Candidates → Send Requests → Wait Admin Approval → Contact Approved Candidates

### Admin Path
Login → View Requests → Update Status → Add Notes → Monitor Platform

## Installation
- Clean, professional layout inspired by Builty Construction theme
- Responsive design for all devices
- Smooth animations and transitions
- Color-coded design system

🎯 **Key Sections**
- **Header/Navigation**: Sticky navbar with mobile hamburger menu
- **Hero Section**: Eye-catching banner with CTA buttons
- **Services**: Grid layout showcasing 4 main services
- **Portfolio**: Filterable project gallery with multiple categories
- **Testimonials**: Client feedback slider with auto-rotation
- **Team**: Professional team member cards
- **Contact**: Contact form with validation + contact information
- **Footer**: Multi-column footer with links and social media

📱 **Responsive**
- Mobile-first design
- Optimized for tablets and desktops
- Touch-friendly interface
- Print-friendly styles

⚡ **Interactive Features**
- Mobile menu toggle
- Portfolio filtering system
- Testimonials auto-slider
- Form validation and submission
- Smooth scroll navigation
- Intersection Observer animations

## Project Structure

```
JMSPro/
├── index.php                    # Main homepage
├── assets/
│   ├── css/
│   │   ├── style.css           # Main styles
│   │   └── responsive.css      # Responsive design
│   ├── js/
│   │   ├── main.js             # Main functionality
│   │   ├── portfolio.js        # Portfolio filtering
│   │   └── slider.js           # Testimonials slider
│   └── images/
│       └── placeholder-*.jpg   # Placeholder images
├── includes/
│   ├── header.php              # HTML head + navbar
│   ├── footer.php              # Footer + scripts
│   └── process_contact.php     # Contact form handler
└── README.md                    # This file
```

## Installation & Setup

### Requirements
- PHP 7.4 or higher
- Apache/Nginx server (XAMPP works great)
- Web browser

### Quick Start

1. **Place in XAMPP**
   ```
   C:\xampp\htdocs\JMSPro\
   ```

2. **Start XAMPP**
   - Start Apache server
   - Start MySQL (optional)

3. **Access the Website**
   ```
   http://localhost/JMSPro
   ```

## Usage

### Customize Content

Edit `index.php` to modify:
- Service cards (lines 20-35)
- Portfolio projects (lines 65-100)
- Testimonials (lines 125-145)
- Team members (lines 165-185)
- Contact information (lines 210-220)

### Update Styling

Modify `assets/css/style.css`:
- Change colors in `:root` CSS variables
- Update fonts
- Adjust spacing and sizing

### Add Images

Replace placeholder images in `assets/images/`:
- Portfolio images: `placeholder-1.jpg` to `placeholder-6.jpg`
- Add your own project photos

### Configure Email

In `includes/process_contact.php`:
- Update `$to` email address (line 21)
- Configure SMTP settings if needed
- Customize email template

## Customization Tips

### Color Scheme
Edit these CSS variables in `style.css`:
```css
:root {
    --primary-color: #FF6B35;      /* Orange */
    --secondary-color: #004E89;    /* Dark Blue */
    --accent-color: #F7B801;       /* Gold */
    --dark-bg: #1a1a1a;
    --light-bg: #f9f9f9;
}
```

### Add New Sections
1. Create HTML markup in `index.php`
2. Add CSS styling in `style.css`
3. Add responsive rules in `responsive.css`
4. Add JavaScript if needed

### Portfolio Categories
Edit the `$projects` array in `index.php` to:
- Add/remove projects
- Change categories
- Update images

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance Tips

1. **Optimize Images**
   - Use WebP format where possible
   - Compress JPEG/PNG files
   - Use appropriate image sizes

2. **Minimize Files**
   - Minify CSS and JavaScript
   - Remove unused styles
   - Use CSS sprites for icons

3. **Caching**
   - Enable browser caching
   - Use server-side caching
   - Implement CDN for assets

## Features to Add

Future enhancements:
- [ ] Database integration for dynamic content
- [ ] Blog section
- [ ] Project detail pages
- [ ] Client testimonials management
- [ ] Team member profiles
- [ ] Photo gallery with lightbox
- [ ] Multi-language support
- [ ] SEO optimization
- [ ] Google Analytics integration
- [ ] Contact form email notifications

## File Sizes

- `style.css`: ~18 KB
- `responsive.css`: ~4 KB
- `main.js`: ~5 KB
- `portfolio.js`: ~2 KB
- `slider.js`: ~3 KB

## License

Free to use and modify for personal and commercial projects.

## Support

For questions or issues, check:
- PHP error logs
- Browser console (F12)
- Contact form functionality

## Credits

Template inspired by Builty Construction WordPress Theme
Built with vanilla PHP, HTML, CSS, and JavaScript

---

**Happy Building! 🏗️**
