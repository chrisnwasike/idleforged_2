# DeepWell Drillers — Borehole Demo Template

## Setup (2 minutes)

1. Copy `borehole-demo/` into `htdocs/idleforged/`
2. Open: `http://localhost/idleforged/borehole-demo/`

## Customize for a client

Edit **only** `config/config.php`. Every value is commented.

Key values to update:
- `BIZ_NAME`, `BIZ_TAGLINE`, `BIZ_PHONE`, `BIZ_EMAIL`
- `WA_NUMBER` — digits only, country code included (e.g. `2348012345678`)
- `PRIMARY_CITY`, `$SERVICE_AREAS`
- `$SERVICES`, `$PROCESS_STEPS`, `$REVIEWS`, `$PROOF_POINTS`, `$TRUST_BULLETS`
- `$SCOPE_INCLUDED`, `$SCOPE_EXCLUDED`, `$SCOPE_VARIABLES`, `$EQUIPMENT_LIST`
- `WARRANTY_TEXT`, `AFTER_SALES_TEXT`, `DRILLING_NOTES`
- `ADMIN_DEMO_MODE` → set to `false` before going live

## File structure

```
borehole-demo/
├── index.php              ← Full single-page site
├── checklist.php          ← Printable site readiness checklist
├── .htaccess
├── README.md
├── config/
│   └── config.php         ← ALL customization here
├── handlers/
│   └── quote_submit.php   ← Form POST handler (JSON response)
├── storage/
│   ├── .htaccess          ← Blocks public access to storage
│   └── leads.json         ← Auto-created on first form submit
├── includes/
│   ├── head.php
│   ├── nav.php
│   └── footer.php
└── assets/
    ├── css/style.css
    ├── js/main.js
    └── img/               ← SVG placeholder images (replace with real photos)
```

## Storage permissions (Linux)

```bash
chmod 755 storage/
chown www-data:www-data storage/
```

## Going live

1. Set `ADMIN_DEMO_MODE = false`
2. Update all business details in `config.php`
3. Replace SVG images with real photos (same filenames, `.png`)
4. Update `$GALLERY_IMAGES` paths in `config.php` from `.svg` to `.png`
