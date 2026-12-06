<?php
require_once __DIR__ . '/includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { die('Неверный ID'); }

$st = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
$st->execute([$id]);
$r = $st->fetch();
if (!$r) { die('Заявка не найдена'); }

$macVal = !empty($r['mac_address']) ? $r['mac_address'] : '00:00:00:00:00:00';
$formLang = $r['lang'] ?? 'ru';

// Шаблоны письма на 2 языках
if ($formLang === 'de') {
    $subject  = $macVal;
    $greeting = "Guten Tag" . ($r['name'] ? ', ' . $r['name'] : '') . "!";
    $thanks   = "Vielen Dank für Ihre Anfrage bei Androzon TV.";
    $yourMsg  = "Ihre Nachricht:";
    $signature = "Mit freundlichen Grüßen,";
} else {
    $subject  = $macVal;
    $greeting = "Здравствуйте" . ($r['name'] ? ', ' . $r['name'] : '') . "!";
    $thanks   = "Спасибо за обращение в Androzon TV.";
    $yourMsg  = "Ваше сообщение:";
    $signature = "С уважением,";
}

$bodyText = $greeting . "\n\n"
          . $thanks . "\n\n"
          . $yourMsg . "\n«" . $r['message'] . "»\n\n"
          . $signature . "\nAndrozon TV\n" . SITE_URL;

$mailto = 'mailto:' . $r['email']
        . '?subject=' . rawurlencode($subject)
        . '&body='    . rawurlencode($bodyText);

// Тексты для страницы-редиректа
if ($formLang === 'de') {
    $title  = 'E-Mail wird geöffnet…';
    $ifNot  = 'Wenn sich Ihr E-Mail-Programm nicht automatisch öffnet, klicken Sie auf die Schaltfläche unten:';
    $btn    = '✉️ E-Mail öffnen';
} else {
    $title  = 'Открываем почту…';
    $ifNot  = 'Если почтовое приложение не открылось автоматически — нажми на кнопку ниже:';
    $btn    = '✉️ Открыть почту';
}
?>
<!DOCTYPE html>
<html lang="<?= $formLang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($title) ?></title>
<meta http-equiv="refresh" content="0;url=<?= htmlspecialchars($mailto) ?>">
<style>
body{font-family:system-ui,sans-serif;background:linear-gradient(135deg,#0a0a14,#10102a);color:#fff;display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px;text-align:center;margin:0}
.box{max-width:420px;background:rgba(255,255,255,.05);border:1px solid rgba(0,229,255,.2);border-radius:20px;padding:40px 30px}
h1{font-size:22px;margin-bottom:14px;color:#00e5ff}
p{color:#9aa0b4;font-size:15px;margin-bottom:20px;line-height:1.5}
a.btn{display:inline-block;padding:14px 30px;background:linear-gradient(135deg,#00e5ff,#a855f7);color:#0a0a14;font-weight:700;text-decoration:none;border-radius:100px;font-size:15px;margin:5px}
a.btn-secondary{background:rgba(255,255,255,.08);color:#fff;border:1px solid rgba(255,255,255,.15)}
.spin{width:40px;height:40px;border:4px solid rgba(0,229,255,.2);border-top-color:#00e5ff;border-radius:50%;animation:spin 1s linear infinite;margin:0 auto 20px}
@keyframes spin{to{transform:rotate(360deg)}}
</style>
</head>
<body>
<div class="box">
  <div class="spin"></div>
  <h1><?= htmlspecialchars($title) ?></h1>
  <p><?= htmlspecialchars($ifNot) ?></p>
  <a class="btn" href="<?= htmlspecialchars($mailto) ?>"><?= $btn ?></a>
  <p style="margin-top:20px;font-size:13px;">Gmail / Outlook / Mail.ru / Яндекс — <?= $formLang === 'de' ? 'wähle unten' : 'выбери ниже' ?>:</p>
  <a class="btn btn-secondary" href="https://mail.google.com/mail/?view=cm&to=<?= rawurlencode($r['email']) ?>&su=<?= rawurlencode($subject) ?>&body=<?= rawurlencode($bodyText) ?>" target="_blank">🟦 Gmail</a>
  <a class="btn btn-secondary" href="https://outlook.live.com/mail/0/deeplink/compose?to=<?= rawurlencode($r['email']) ?>&subject=<?= rawurlencode($subject) ?>&body=<?= rawurlencode($bodyText) ?>" target="_blank">🟧 Outlook</a>
  <a class="btn btn-secondary" href="https://e.mail.ru/compose/?to=<?= rawurlencode($r['email']) ?>&subject=<?= rawurlencode($subject) ?>&body=<?= rawurlencode($bodyText) ?>" target="_blank">🔵 Mail.ru</a>
  <a class="btn btn-secondary" href="https://mail.yandex.ru/compose?to=<?= rawurlencode($r['email']) ?>&subj=<?= rawurlencode($subject) ?>&body=<?= rawurlencode($bodyText) ?>" target="_blank">🔴 Яндекс</a>
</div>
<script>
window.location.href = <?= json_encode($mailto) ?>;
</script>
</body>
</html>