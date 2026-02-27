# ProRoof Nigeria — Roofing Demo Template

## Setup (2 minutes)

1. Copy the `roofing-demo/` folder into your `htdocs/idleforged/` directory
2. Open: `http://localhost/idleforged/roofing-demo/`

## Customise for a client

Edit **only** `config/config.php`. Every section is commented.

Key things to change:
- `BIZ_NAME`, `BIZ_TAGLINE`, `BIZ_PHONE`, `BIZ_EMAIL`
- `WA_NUMBER` (digits only, with country code, no `+`)
- `PRIMARY_CITY`, `$SERVICE_AREAS`
- `$REVIEWS`, `$SERVICES`, `$PROOF_POINTS`
- `ADMIN_DEMO_MODE` → set to `false` when live

## Storage permissions (Linux/Apache)

```bash
chmod 755 storage/
chown www-data:www-data storage/
```

Leads are stored in `storage/leads.json`.

## File structure

```
roofing-demo/
├── index.php              ← Full single-page site
├── .htaccess              ← Security rules
├── README.md
├── config/
│   └── config.php         ← ALL customization here
├── handlers/
│   └── quote_submit.php   ← Form POST handler (JSON response)
├── storage/
│   ├── .htaccess          ← Blocks public access
│   └── leads.json         ← Created automatically on first submission
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── img/               ← SVG placeholder images
```

## Demo mode

Set `ADMIN_DEMO_MODE = true` in config to show the "Demo — your branding replaces this in 48 hrs" banner.
Set to `false` for live client sites.

## Going live

1. Upload to server
2. Update `config/config.php` with client's real details
3. Set `ADMIN_DEMO_MODE = false`
4. Replace SVG placeholder images with real photos in `assets/img/`
5. Ensure `storage/` is writable
