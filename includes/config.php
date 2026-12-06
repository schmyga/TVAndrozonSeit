<?php
// Часовой пояс (Берлин)
date_default_timezone_set('Europe/Berlin');

// ============ НАСТРОЙКИ САЙТА ============
define('SITE_NAME', 'Androzon TV');
define('SITE_URL',  'https://tv.androzon.de');
define('ADMIN_LOGIN', 'admin');

// ⬇⬇⬇ ВСТАВЬ СЮДА СТАРЫЙ ХЭШ ИЗ ТЕКУЩЕГО config.php (НЕ МЕНЯЙ!)
define('ADMIN_PASS_HASH', '$2y$10$rHkVljOyDXhHEuw3I06xqevN.AOszSHljE0ZHDPI9xaVKcAJ8Hdgy');

// ============ БАЗА ДАННЫХ ============
define('DB_HOST', 'localhost');
define('DB_NAME', 'u519864346_androzon');
define('DB_USER', 'u519864346_musik');
define('DB_PASS', 'VikaSer23+');

// ============ EMAIL SMTP ============
define('NOTIFY_EMAIL',   'admin@tv.androzon.de');
define('MAIL_FROM',      'noreply@tv.androzon.de');
define('MAIL_FROM_NAME', 'Androzon TV');

define('SMTP_HOST', 'smtp.hostinger.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'admin@tv.androzon.de');
define('SMTP_PASS', 'VikaSer23+');

// ============ TELEGRAM ============
define('TG_BOT_TOKEN', '8932616585:AAHWRIk3hRy4lHn9mb6KZ_DnIyxL2qcoeV4');
define('TG_CHAT_ID',   '201195463');

// ============ WHATSAPP (CallMeBot) ============
define('WA_PHONE',  '');  // ← твой номер, например +4915123456789
define('WA_APIKEY', '');  // ← APIKEY от CallMeBot

// ============ ЗАГРУЗКИ ============
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', SITE_URL . '/assets/uploads/');

// ============ ЛОГОТИП ============
define('LOGO_URL', SITE_URL . '/assets/img/logo.png');

// ============ КАТЕГОРИИ ============
$CATEGORIES = [
  'samsung' => ['ru' => 'Samsung TV',     'de' => 'Samsung TV',     'icon' => '📺'],
  'lg'      => ['ru' => 'LG Smart TV',    'de' => 'LG Smart TV',    'icon' => '🖥️'],
  'firetv'  => ['ru' => 'Fire TV Stick',  'de' => 'Fire TV Stick',  'icon' => '🔥'],
  'android' => ['ru' => 'Android TV Box', 'de' => 'Android TV Box', 'icon' => '🤖'],
  'help'    => ['ru' => 'Помощь',         'de' => 'Hilfe',          'icon' => '🆘'],
];