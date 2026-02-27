<?php
// includes/head.php — include after config.php is loaded
$_title = $page_title ?? (BIZ_NAME . ' — ' . BIZ_TAGLINE);
$_base  = $base_path  ?? '';
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= s(BIZ_NAME) ?> — <?= s(BIZ_TAGLINE) ?> Serving <?= s(PRIMARY_CITY) ?> and surrounding areas.">
<meta property="og:title" content="<?= s(BIZ_NAME) ?> — Borehole Drilling in <?= s(PRIMARY_CITY) ?>">
<meta property="og:description" content="<?= s(BIZ_TAGLINE) ?>">
<title><?= s($_title) ?></title>

<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<!-- Google Fonts: Plus Jakarta Sans + DM Sans -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="<?= $_base ?>assets/css/style.css">
