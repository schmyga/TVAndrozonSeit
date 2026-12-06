<?php
require_once __DIR__ . '/config.php';

function sendNotifyEmail($name, $phone, $email, $mac, $macPhotoPath, $message, $type = 'contact') {
    global $pdo;
    $postId = $pdo ? $pdo->lastInsertId() : 0;

    // Определяем язык
    $formLang = 'ru';
    if ($pdo && $postId) {
        $st = $pdo->prepare("SELECT lang FROM contacts WHERE id=?");
        $st->execute([$postId]);
        $row = $st->fetch();
        if ($row && !empty($row['lang'])) $formLang = $row['lang'];
    }
    $flag = ($formLang === 'de') ? '🇩🇪' : '🇷🇺';

    // Экранирование
    $safeName    = htmlspecialchars($name ?: '—', ENT_QUOTES, 'UTF-8');
    $safePhone   = htmlspecialchars($phone ?: '—', ENT_QUOTES, 'UTF-8');
    $safeEmail   = htmlspecialchars($email ?: '—', ENT_QUOTES, 'UTF-8');
    $safeMessage = htmlspecialchars($message ?: '—', ENT_QUOTES, 'UTF-8');

    // MAC — только для help
    $showMac = ($type === 'help');
    $macShow = '';
    if ($showMac) {
        $macShow = !empty($mac) ? $mac : '00:00:00:00:00:00';
        $macShow = htmlspecialchars($macShow, ENT_QUOTES, 'UTF-8');
    }

    $text  = "{$flag} <b>НОВАЯ ЗАЯВКА #" . $postId . "</b>\n";
    $text .= "📅 " . date('d.m.Y H:i') . "\n";
    $text .= str_repeat('━', 25) . "\n";
    $text .= "📧 <b>Email:</b> " . $safeEmail . "\n";
    if ($showMac) {
        $text .= "🔢 <b>MAC:</b>   " . $macShow . "\n";
    }
    $text .= "👤 <b>Имя:</b>   " . $safeName . "\n";
    $text .= "📞 <b>Тел:</b>   " . $safePhone . "\n\n";
    $text .= "💬 <b>Сообщение:</b>\n" . $safeMessage;

    $buttons = [
        ['text' => '✉️ Ответить', 'url' => SITE_URL . '/reply.php?id=' . $postId],
        ['text' => '🌐 Админка',  'url' => SITE_URL . '/admin/contacts.php'],
    ];
    $keyboard = ['inline_keyboard' => [$buttons]];

    $url = 'https://api.telegram.org/bot' . TG_BOT_TOKEN . '/sendMessage';
    $data = [
        'chat_id' => TG_CHAT_ID,
        'text' => $text,
        'parse_mode' => 'HTML',
        'disable_web_page_preview' => true,
        'reply_markup' => json_encode($keyboard),
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
    ]);
    $result = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    $logLine = date('Y-m-d H:i:s') . " | post #$postId | type:$type | lang:$formLang | " . ($err ? "ERR:$err" : '') . " | RESP: " . substr((string)$result, 0, 200) . "\n";
    @file_put_contents(__DIR__ . '/../tg_log.txt', $logLine, FILE_APPEND);

    return $result !== false;
}

function sendReplyToClient($postId, $replyText) {
    return false;
}