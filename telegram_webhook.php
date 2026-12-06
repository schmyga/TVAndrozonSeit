<?php
/**
 * Telegram Webhook — принимает команды от бота
 * Настроить: https://api.telegram.org/bot<TOKEN>/setWebhook?url=https://tv.androzon.de/telegram_webhook.php
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/mailer.php';
require_once __DIR__ . '/includes/db.php';

$input = file_get_contents('php://input');
if (!$input) exit;

$update = json_decode($input, true);
if (!$update) exit;

$message = $update['message'] ?? null;
if (!$message) exit;

$chatId = $message['chat']['id'] ?? 0;
$text   = trim($message['text'] ?? '');

// Отвечаем только владельцу
if ((string)$chatId !== (string)TG_CHAT_ID) {
    tgSend($chatId, "⛔ Не авторизован.");
    exit;
}

// /start
if ($text === '/start') {
    tgSend($chatId, "👋 <b>Androzon Bot</b>\n\nЧтобы ответить клиенту:\n<code>/reply ID Текст ответа</code>\n\nПример:\n<code>/reply 5 Здравствуйте! Ваша заявка принята.</code>\n\nПосмотреть все заявки:\n" . SITE_URL . "/admin/contacts.php");
    exit;
}

// /help
if ($text === '/help') {
    tgSend($chatId, "📖 <b>Команды:</b>\n\n<code>/reply ID текст</code> — отправить ответ клиенту\n<code>/list</code> — последние 5 заявок\n\nID заявки — в уведомлении о новой заявке.");
    exit;
}

// /list — последние 5 заявок
if ($text === '/list') {
    $rows = $pdo->query("SELECT id, email, mac_address, name, replied, created_at FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll();
    if (!$rows) { tgSend($chatId, "Заявок нет."); exit; }
    $out = "📋 <b>Последние заявки:</b>\n\n";
    foreach ($rows as $r) {
        $status = $r['replied'] ? '✅' : '🆕';
        $out .= "$status <b>#" . $r['id'] . "</b> — " . ($r['name'] ?: 'без имени') . "\n";
        $out .= "   " . $r['email'] . "\n";
        $out .= "   " . $r['created_at'] . "\n\n";
    }
    $out .= "Ответить: <code>/reply ID текст</code>";
    tgSend($chatId, $out);
    exit;
}

// /reply ID Текст
if (preg_match('~^/reply\s+(\d+)\s+(.+)$~s', $text, $m)) {
    $id   = (int)$m[1];
    $body = trim($m[2]);

    if (!$body) { tgSend($chatId, "❌ Пустой ответ."); exit; }

    $st = $pdo->prepare("SELECT * FROM contacts WHERE id=?");
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { tgSend($chatId, "❌ Заявка #$id не найдена."); exit; }
    if (!$row['email']) { tgSend($chatId, "❌ У заявки #$id нет email."); exit; }

    $ok = sendReplyToClient($id, $body);

    if ($ok) {
        tgSend($chatId, "✅ <b>Ответ отправлен!</b>\n\nКому: " . $row['email'] . "\nЗаявка: #$id\n\nТекст:\n" . $body);
    } else {
        tgSend($chatId, "❌ Ошибка отправки. Проверь SMTP-настройки.");
    }
    exit;
}

// Неизвестная команда
tgSend($chatId, "❓ Неизвестная команда. Используй /help");

/**
 * Отправка сообщения в Telegram
 */
function tgSend($chatId, $text) {
    $url = 'https://api.telegram.org/bot' . TG_BOT_TOKEN . '/sendMessage';
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true,
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
    ]);
    curl_exec($ch);
    curl_close($ch);
}