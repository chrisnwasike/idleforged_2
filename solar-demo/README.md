# SunPower Energy — Solar Demo Template

## Setup (2 minutes)

1. Copy `solar-demo/` into `htdocs/idleforged/`
2. Open: `http://localhost/idleforged/solar-demo/`

## Customize for a client

Edit **only** `config/config.php`. Everything is commented with examples.

Key values to update:
- `BIZ_NAME`, `BIZ_TAGLINE`, `BIZ_PHONE`, `BIZ_EMAIL`
- `WA_NUMBER` — digits only, include country code (e.g. `2348012345678`)
- `PRIMARY_CITY`, `$SERVICE_AREAS`
- `$PACKAGES`, `$SERVICES`, `$REVIEWS`, `$PROOF_POINTS`, `$TRUST_BULLETS`
- `WARRANTY_TEXT`, `AFTER_SALES_TEXT`
- `ADMIN_DEMO_MODE` → set to `false` before going live

## File structure

```
solar-demo/
├── index.php              ← Full single-page site
├── checklist.php          ← Printable planning checklist (lead magnet)
├── .htaccess
├── README.md
├── config/
│   └── config.php         ← ALL customization here
├── handlers/
│   └── quote_submit.php   ← Form POST handler (returns JSON)
├── storage/
│   ├── .htaccess          ← Blocks public access
│   └── leads.json         ← Auto-created on first submission
├── includes/
│   ├── head.php           ← <head> meta + CSS links
│   ├── nav.php            ← Reusable navigation
│   └── footer.php         ← Reusable footer + mobile CTA bar
└── assets/
    ├── css/style.css
    ├── js/main.js
    └── img/               ← SVG placeholder images (replace with real photos)
```

## Storage permissions (Linux/Apache)

```bash
chmod 755 storage/
chown www-data:www-data storage/
```

## Demo mode

`ADMIN_DEMO_MODE = true` → shows top banner "Demo Template — your branding replaces this in 48 hours"
`ADMIN_DEMO_MODE = false` → banner hidden, site looks fully live

## Replacing placeholder images

The SVGs in `assets/img/` are clean placeholders. Replace with real photos using the same filenames:
- `hero-solar.png`
- `install-1.png` through `install-6.png`
- Update paths in `$GALLERY_IMAGES` array in `config.php` (change `.svg` to `.png`)
