<?php
define('SITE_NAME', 'IdleForged');
define('SITE_TAGLINE', 'Convert Searches to WhatsApp Requests');
define('SITE_EMAIL', 'hello@idleforged.com');
define('SITE_PHONE', '+234 901 800 4458');
define('WHATSAPP_NUMBER', '2349018004458');
define('WHATSAPP_MESSAGE', 'Hi Chris, I saw your demo. I run a [business type] in [city]. I want more WhatsApp estimate requests. Can we talk?');
define('BASE_URL', 'http://localhost/idleforged_2');
define('STORAGE_PATH', __DIR__ . '/../storage/');

function whatsapp_link($msg = null) {
    $message = $msg ?? WHATSAPP_MESSAGE;
    return 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($message);
}
