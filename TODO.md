# IdleForged — Launch Readiness TODO
**Target launch: Monday 2nd March 2026**

---

## Priority Order for the Next 48 Hours

1. Hosting setup + domain pointing *(do first — DNS takes time)*
2. SSL certificate + `BASE_URL` update
3. Set `ADMIN_DEMO_MODE = false` on all 3 demos
4. Fix roofing demo WhatsApp number format
5. Uncomment `.htaccess` directory protection
6. Clear test lead data from solar demo
7. Add email notifications for all form handlers
8. Add favicon + `og:image`
9. End-to-end testing on live server

---

## 1. BLOCKERS — Will Break the Site at Launch

- [ ] **Update `BASE_URL`** in `/includes/config.php` from `http://localhost/idleforged_2` to your live production domain (e.g. `https://idleforged.com`). Every internal link, form redirect, CSS/JS load, and demo link depends on this constant.

- [ ] **Fix roofing demo WhatsApp number** — `roofing-demo/config/config.php` lines 17 & 21: both `BIZ_PHONE_ACTUAL` and `WA_NUMBER` contain `'+2349018004458'` with a `+` prefix. WhatsApp's `wa.me` format requires digits only. Strip the `+` from both constants.

- [ ] **Set `ADMIN_DEMO_MODE = false`** in all three demo configs — until done, every demo page displays a visible "Demo Template" banner to real visitors:
  - `solar-demo/config/config.php` — line 273
  - `roofing-demo/config/config.php` — line 169
  - `borehole-demo/config/config.php` — line 316

- [ ] **Clear test lead data** — `/solar-demo/storage/leads.json` contains a real person's name, phone number, location, and budget from a local test session (25 Feb). Reset the file to `[]` before going live.

---

## 2. HOSTING & DEPLOYMENT — Nothing Is Live Yet

- [ ] **Choose and provision production hosting** — site is still on localhost XAMPP. PHP 7.4+ required. Shared cPanel hosting (Namecheap, A2 Hosting, etc.) works fine.

- [ ] **Register/point your domain** — DNS propagation can take 24–48 hours. If not done, do it immediately.

- [ ] **Install SSL certificate** — most hosts provide free Let's Encrypt SSL. Enable it and force HTTPS.

- [ ] **Upload all project files** to your web root (`public_html/` or equivalent). Ensure `.htaccess` files are included — FTP clients often hide dotfiles by default.

- [ ] **Set storage directory permissions** — on Linux hosting, all `/storage/` directories need to be writable by the web server:
  - `/storage/`
  - `/solar-demo/storage/`
  - `/roofing-demo/storage/`
  - `/borehole-demo/storage/`

  Run `chmod 755` on each (or `chmod 775` if required by your host's user/group setup).

- [ ] **Verify PHP and `.htaccess` are working** — after upload, load your domain and confirm pages render. Apache's `mod_rewrite` must be enabled for `.htaccess` rules to work; check with your host if unsure.

---

## 3. SECURITY

- [ ] **Uncomment directory protection in root `.htaccess`** (lines 12–15). Currently anyone can visit `yourdomain.com/storage/contact_submissions.json` and read all lead data. Uncomment the `<DirectoryMatch>` block.

- [ ] **Verify directory protection in each demo `.htaccess`** — confirm `solar-demo/`, `roofing-demo/`, and `borehole-demo/` each block direct browser access to their `/storage/`, `/config/`, and `/handlers/` directories.

- [ ] **Add HTTPS redirect in root `.htaccess`** — no forced HTTPS redirect currently exists. Add a `RewriteRule` to redirect all HTTP traffic to HTTPS, or configure it at the hosting panel level.

- [ ] **Add rate limiting to main contact and audit form handlers** — `handlers/contact_submit.php` and `handlers/audit_submit.php` have no rate limiting. Only the demo quote handlers have the 5-req/5-min IP check. Apply the same pattern to the main site forms.

---

## 4. CONFIGURATION

- [ ] **Review `WHATSAPP_MESSAGE`** in `/includes/config.php` — the pre-filled CTA message reads "Hi Chris, I saw your demo…". Confirm the name and tone are correct for how you want to be contacted by prospective clients.

- [ ] **Verify `SITE_EMAIL`** (`hello@idleforged.com`) — confirm this inbox exists, is receiving mail, and is actively monitored. It appears in the footer, privacy page, terms page, and form error handling.

- [ ] **Confirm demo WhatsApp numbers are intentional:**
  - Solar demo: `2348023456789` — sequential placeholder
  - Borehole demo: `2348034567890` — sequential placeholder
  - Roofing demo: `2349018004458` — same as main site number

  If these demos are for prospect viewing only, placeholders are fine. If real quote leads should come through, point them to real numbers.

- [ ] **Review demo business names and content** — `ProRoof Nigeria`, `SunPower Energy`, `DeepWell Drillers`, their reviews, proof points, and gallery captions are all placeholder. Confirm you're happy showing this content to prospective clients as representative demo work.

---

## 5. MISSING ASSETS

- [ ] **Create and add a favicon** — no `favicon.ico` exists and no `<link rel="icon">` is in `head.php`. Every browser tab will show a blank icon. Create a 32×32 or 64×64 PNG/ICO from your "IF" mark and reference it in `includes/head.php`.

- [ ] **Add `og:image` meta tag** in `includes/head.php` — social sharing currently has title and description but no image. When your URL is shared on WhatsApp or LinkedIn it will show no preview image. Create a 1200×630px branded image and add `<meta property="og:image" content="...">`.

- [ ] **Add `og:url` meta tag** in `includes/head.php` — missing from the current Open Graph block. Add `<meta property="og:url" content="<?= BASE_URL ?>">`.

- [ ] **Create `robots.txt`** in the project root — prevents search engines from indexing `/storage/`, `/handlers/`, and `/includes/` paths. Also the place to reference your sitemap URL.

- [ ] **Create `sitemap.xml`** in the project root — list all public URLs (home, demos, about, contact, audit, privacy, terms) to help Google/Bing index the site faster after launch.

---

## 6. EMAIL NOTIFICATIONS — You Won't Know When Leads Arrive

- [ ] **Add email alert to contact form handler** (`handlers/contact_submit.php`) — currently writes to JSON silently. Add a `mail()` or PHPMailer call to notify `hello@idleforged.com` on every submission, with all fields in the email body.

- [ ] **Add email alert to audit form handler** (`handlers/audit_submit.php`) — same issue. A business owner completing the audit and leaving contact details will go unnoticed until you manually open the JSON file.

- [ ] **Add email alert to each demo quote handler:**
  - `solar-demo/handlers/quote_submit.php`
  - `roofing-demo/handlers/quote_submit.php`
  - `borehole-demo/handlers/quote_submit.php`

- [ ] **Verify your host allows outbound PHP `mail()`** — some shared hosts block it. If blocked, configure SMTP via PHPMailer with Gmail, Brevo, or Mailgun.

---

## 7. CONTENT & COPY

- [ ] **Review the index.php pricing section** (line 995, `id="pricing"`) — verify the three package tiers ("Capture Page", "Growth System", "Lead Engine") have accurate pricing, descriptions, and CTAs that reflect what you're actually selling on launch day.

- [ ] **Verify footer "Services" link names match pricing section headings** — footer links "Capture Page", "Growth System", "Lead Engine" all point to `/#pricing`. Confirm these names exactly match the headings in the pricing section so anchor scrolling lands correctly.

- [ ] **Review the `about.php` founder attribution** — currently reads "— Founder, IdleForged" with no name. Decide whether to name yourself here; a first name adds credibility.

- [ ] **Review terms.php and privacy.php for accuracy** — both reference JSON file storage and IP address collection. Confirm these practices comply with Nigerian NDPR requirements for collecting data from Nigerian residents.

- [ ] **Decide on the commented-out demo niches in `demos.php`** — POP Ceiling, Aluminum Works, and Interlocking Paving are commented out. Either tease them as "coming soon" or keep the page clean with 3 live demos only for launch.

---

## 8. ANALYTICS & TRACKING

- [ ] **Add Google Analytics 4 (or Plausible)** — no tracking exists on any page. Add at minimum a GA4 snippet to `includes/head.php` so you have visibility into traffic sources and page views from day one.

- [ ] **Track WhatsApp link clicks as conversion events** — your entire conversion model is WhatsApp CTAs. Add a `data-` attribute to WhatsApp `<a>` tags and fire a GA4 event on click to measure conversions from the start.

---

## 9. FORM UX

- [ ] **Improve server-side validation error handling** in `handlers/contact_submit.php` and `handlers/audit_submit.php` — currently a validation failure returns a bare plain-text `422` response ("Validation error: Name is required."). Redirect back to the form with an error query parameter and display a styled message instead.

---

## 10. PRE-LAUNCH TESTING CHECKLIST

Run all of the following on the **live production server** (not localhost) before announcing:

**Pages & Rendering**
- [ ] Homepage loads — all sections render, fonts load, hero blobs animate
- [ ] Demos page loads — all 3 demo cards show with correct thumbnails and "Open demo" links
- [ ] About, Contact, Audit, Privacy, Terms pages all render correctly
- [ ] View page source — confirm `BASE_URL` is the production domain everywhere, not `localhost`
- [ ] Check for broken images on every page — hero backgrounds, demo galleries, before/after photos

**Forms**
- [ ] Contact form — submit with valid data → confirm JSON write + success redirect
- [ ] Contact form — submit with missing required field → confirm user-friendly error handling
- [ ] Audit form — complete all 12 questions + submit lead capture → confirm JSON write + redirect
- [ ] Solar demo quote form → confirm JSON write + WhatsApp redirect with pre-filled message
- [ ] Roofing demo quote form → confirm JSON write + WhatsApp redirect
- [ ] Borehole demo quote form → confirm JSON write + WhatsApp redirect
- [ ] Confirm `/storage/` files are being created and written to correctly (check files after submissions)

**WhatsApp Links**
- [ ] Main site WhatsApp CTA (navbar, hero, footer, mobile bar) → opens WhatsApp with correct pre-filled message
- [ ] Roofing demo — all WhatsApp CTAs → confirm no `+` in the `wa.me` URL, message pre-fills correctly
- [ ] Solar demo — all WhatsApp CTAs → test on a real mobile device
- [ ] Borehole demo — all WhatsApp CTAs → test on a real mobile device

**Demo Banners**
- [ ] Open each demo and confirm the "Demo Template" banner is **not** visible
- [ ] Confirm all three demo sites show real-looking business content, not placeholder names

**Security**
- [ ] Try loading `yourdomain.com/storage/contact_submissions.json` directly in a browser — should return 403 Forbidden
- [ ] Try loading `yourdomain.com/solar-demo/storage/leads.json` — should return 403
- [ ] Try loading `yourdomain.com/includes/config.php` — should return 403
- [ ] Load `http://yourdomain.com` (no S) — confirm it redirects to `https://`

**Mobile**
- [ ] Test on a real Android phone (Chrome) — check forms, sticky WhatsApp bar, and all CTAs
- [ ] Test on an iPhone (Safari) — check forms, fonts, and WhatsApp links
- [ ] Confirm the mobile sticky bar appears at the bottom and the WhatsApp button works

**Edge Cases**
- [ ] Visit a non-existent URL (`yourdomain.com/doesnotexist`) — confirm error page is acceptable
- [ ] Submit a demo quote form with no JavaScript enabled — confirm PHP fallback handles it

---

## 11. QUICK WINS *(Low Effort, Nice to Have)*

- [ ] Add `rel="canonical"` to each page in `includes/head.php` to avoid duplicate content if the host serves both `www.` and non-`www.` versions
- [ ] Add Subresource Integrity (SRI) hashes to Bootstrap and Bootstrap Icons CDN links in `includes/head.php`
- [ ] Clear browser cache and XAMPP temporary files before final pre-launch review to avoid seeing stale localhost versions
