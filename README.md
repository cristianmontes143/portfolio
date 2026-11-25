# Cristian D. Montes — Personal Portfolio Website

A modern, responsive, interactive personal portfolio built with modular PHP 8, HTML5, Tailwind CSS, and vanilla JavaScript. Designed to run out-of-the-box in Laragon (`http://portfolio.test` or `http://localhost/portfolio`) with zero build-tool overhead.

## Project Structure

```text
portfolio/
├── index.php                     # Main portfolio page
├── resume.php                    # Printable / Save-as-PDF Resume & CV
├── api/
│   └── contact.php               # Secure AJAX contact endpoint (CSRF, honeypot, validation, rate limit)
├── config/
│   ├── site.php                  # Personal details, SEO metadata, email & social links
│   └── database.php              # Optional MySQL / PostgreSQL PDO config
├── data/
│   ├── skills.php                # Categorized skills & proficiency bars
│   ├── projects.php              # Structured project catalog (easy to add/edit)
│   ├── experience.php            # Professional timeline entries
│   └── education.php             # Academic degree & editable certification slots
├── includes/
│   ├── helpers.php               # Escaping, CSRF tokens, data loaders, PDO helper
│   ├── icons.php                 # Inline Lucide-style SVG icons
│   ├── head.php / navbar.php / preloader.php / footer.php
│   └── sections/                 # hero, about, skills, projects, experience, education, contact
├── assets/
│   ├── css/main.css              # Design tokens, dark/light theme & animations
│   ├── js/app.js                 # Theme toggle, scrollspy, filters, modal, contact form
│   └── images/                   # Profile placeholder, favicon & project previews
├── database/
│   └── schema.sql                # Optional MySQL / PostgreSQL schema
└── storage/
    └── messages/                 # Saved contact submissions (protected by .htaccess)
```

## Quick Customization Guide

1. **Profile Picture**: Place your portrait photo at `assets/images/profile.jpg`, then update `'photo' => 'assets/images/profile.jpg'` in `config/site.php`.
2. **Email & Social Links**: Update `contact` and `socials` inside `config/site.php`.
3. **Add or Edit Projects**: Open `data/projects.php` and edit or duplicate any entry in `'items'`. Adding a `'demo_url'` makes the primary button open your live site directly; leaving it blank opens the interactive Project Details preview modal.
4. **Update Experience & Certifications**: Replace bracketed placeholders (`[Organization Name]`, `[Start Year]`, certification slots) in `data/experience.php` and `data/education.php`.
5. **Connect MySQL or PostgreSQL (Optional)**:
   - Import `database/schema.sql` into your database.
   - Set `'enabled' => true` and configure your credentials in `config/database.php`.
   - Even without a database, all contact form submissions are securely saved to `storage/messages/submissions.jsonl`.
# portfolio
