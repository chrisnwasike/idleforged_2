# IdleForged, Setup Guide

## Requirements
- PHP 7.4+ (8.x recommended)
- Apache with mod_rewrite (or any PHP-capable server)
- No database, no Composer, no Node

## Local Setup (XAMPP / WAMP / Laragon)

1. Copy the `idleforged/` folder into your `htdocs` directory.
2. Open: `http://localhost/idleforged/`

That's it for basic viewing.

## Storage permissions (form submissions)

The `storage/` directory must be writable by the web server process.

**Windows (XAMPP):** Usually writable by default.

**Linux/macOS (Apache):**
```bash
cd /var/www/html/idleforged
chmod 755 storage/
chown www-data:www-data storage/
```

Form data is written to:
- `storage/audit_submissions.json`, audit form submissions
- `storage/contact_submissions.json`, contact form submissions

## Configuration

Edit `/includes/config.php` to update:
- `WHATSAPP_NUMBER`, your actual WhatsApp number (digits only, with country code, no `+`)
- `SITE_EMAIL`, your contact email
- `BASE_URL`, change to your live domain when deploying

## Going live

1. Upload all files to your server root or subdirectory.
2. Update `BASE_URL` in `includes/config.php`.
3. Ensure `storage/` is writable.
4. Update demo subdomain links in `demos.php` when your demo sites are ready.

## File structure

```
idleforged/
├── index.php              ← Home page
├── demos.php              ← Demo gallery
├── about.php              ← About page
├── audit.php              ← Conversion audit tool
├── contact.php            ← Contact page
├── privacy.php            ← Privacy policy
├── terms.php              ← Terms of service
├── .htaccess              ← Apache security rules
├── includes/
│   ├── config.php         ← Site constants (edit this)
│   ├── head.php           ← HTML head, fonts, CSS
│   ├── nav.php            ← Navigation bar
│   └── footer.php         ← Footer + mobile sticky bar
├── assets/
│   ├── css/style.css      ← All custom styles
│   └── js/main.js         ← Reveal animations, audit scoring
├── handlers/
│   ├── audit_submit.php   ← Processes audit form
│   └── contact_submit.php ← Processes contact form
└── storage/
    ├── .htaccess          ← Blocks direct browser access
    └── README.md          ← Storage notes
```

## Customisation checklist

- [ ] Update WhatsApp number in `includes/config.php`
- [ ] Update `BASE_URL` to match your domain
- [ ] Replace placeholder email in `config.php`
- [ ] Update demo subdomain links in `demos.php` when live
- [ ] Add real project photos to demos as they're built
- [ ] Test form submissions locally before deploying
- [ ] Verify `storage/` is writable on your server
