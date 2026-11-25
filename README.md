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
   - Set `'enabled' => true` in `config/database.php` (or set `DATABASE_URL` / `DB_*` environment variables on Render).
   - Even without a database, all contact form submissions are securely saved to `storage/messages/submissions.jsonl`.

## Deploying on Render (Docker)

This repository includes a production-ready `Dockerfile`, `docker/entrypoint.sh`, `.dockerignore`, `health.php`, and `render.yaml` Blueprint.

### Option A: Render Dashboard (Manual Web Service)
1. Push this project to a GitHub repository (e.g., under `github.com/cristianmontes143`).
2. Go to [Render Dashboard](https://dashboard.render.com/) and click **New + -> Web Service**.
3. Connect your GitHub repository.
4. Render will automatically detect **Language / Runtime: Docker** using `./Dockerfile`.
5. Set **Health Check Path** to `/health.php` (optional, recommended) and click **Create Web Service**.

### Option B: Render Blueprint (`render.yaml`)
1. Push the repository to GitHub.
2. In Render Dashboard, click **New + -> Blueprint**, select your repository, and click **Apply**.

> **Tip for Contact Form Persistence on Render Free Plan:** Free containers have an ephemeral filesystem (local files in `storage/messages/` reset on redeploy/restart). To keep contact messages permanently, create a free PostgreSQL database on Render, run the PostgreSQL snippet from `database/schema.sql`, and add its Internal Database URL as the `DATABASE_URL` environment variable on your Web Service.
# portfolio
