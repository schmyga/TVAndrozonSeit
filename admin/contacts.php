<?php
require_once __DIR__.'/auth.php';
require_once __DIR__.'/../includes/db.php';

if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    $st = $pdo->prepare("SELECT mac_photo FROM contacts WHERE id=?"); $st->execute([$id]);
    $row = $st->fetch();
    if ($row && $row['mac_photo'] && file_exists(UPLOAD_DIR.$row['mac_photo'])) @unlink(UPLOAD_DIR.$row['mac_photo']);
    $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([$id]);
    header('Location: contacts.php'); exit;
}
if (isset($_GET['clear'])) { $pdo->exec("DELETE FROM contacts"); header('Location: contacts.php'); exit; }

$rows = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Заявки</title>
<link rel="icon" type="image/png" href="<?= LOGO_URL ?>">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.admin-wrap{max-width:1500px;margin:40px auto;padding:0 20px}
.admin-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:26px;gap:20px;flex-wrap:wrap}
.admin-logo{display:flex;align-items:center;gap:12px;font-weight:800;font-size:20px}
.admin-logo img{height:40px;border-radius:8px}
table{width:100%;border-collapse:collapse;background:rgba(255,255,255,.04);border-radius:12px;overflow:hidden;font-size:14px}
th,td{padding:12px;text-align:left;border-bottom:1px solid rgba(255,255,255,.06);vertical-align:top}
th{background:rgba(0,229,255,.08);color:#00e5ff;font-size:12px;text-transform:uppercase}
td a{color:#00e5ff}
.empty{padding:60px;text-align:center;color:#9aa0b4}
.msg{max-width:240px;word-break:break-word}
.mac-thumb{width:70px;border-radius:8px;cursor:pointer;transition:transform .2s}
.mac-thumb:hover{transform:scale(1.05)}
.btn-sm{padding:8px 16px;font-size:13px;border-radius:8px;background:linear-gradient(135deg,#00e5ff,#a855f7);color:#0a0a14;font-weight:600;border:0;cursor:pointer;text-decoration:none;display:inline-block}
.btn-danger{background:linear-gradient(135deg,#ff5577,#ff2d95);color:#fff}
.actions{display:flex;gap:10px;font-size:20px;align-items:center;position:relative}
.actions a,.actions button{transition:transform .2s;text-decoration:none;background:none;border:0;cursor:pointer;color:#00e5ff;font-size:20px;padding:0;line-height:1}
.actions a:hover,.actions button:hover{transform:scale(1.25)}
.lang-flag{font-size:16px;margin-right:4px}
.reply-dropdown{position:relative;display:inline-block}
.reply-menu{display:none;position:absolute;top:100%;right:0;background:#10102a;border:1px solid rgba(0,229,255,.3);border-radius:10px;box-shadow:0 10px 40px rgba(0,0,0,.7);min-width:200px;z-index:1000;padding:6px;margin-top:6px}
.reply-menu.open{display:block}
.reply-menu a{display:block;padding:10px 14px;color:#fff;font-size:14px;text-decoration:none;border-radius:6px;transition:background .15s;white-space:nowrap}
.reply-menu a:hover{background:rgba(0,229,255,.15);color:#00e5ff}
tr:target{animation:rowHighlight 3s ease-out}
@keyframes rowHighlight{0%{background:rgba(0,229,255,.35)}100%{background:transparent}}
tr:target td{box-shadow:inset 0 0 0 2px #00e5ff}
</style>
</head><body>
<div class="admin-wrap">
  <div class="admin-head">
    <div class="admin-logo">
      <img src="<?= LOGO_URL ?>" alt="logo">
      <span>📬 Заявки (<?= count($rows) ?>)</span>
    </div>
    <div>
      <?php if ($rows): ?><a href="?clear=1" class="btn-sm btn-danger" onclick="return confirm('Удалить ВСЕ заявки?')">Очистить всё</a><?php endif; ?>
      <a href="dashboard.php" class="btn-sm" style="margin-left:8px;">← Инструкции</a>
      <a href="logout.php" style="color:#ff5577;margin-left:14px;">Выйти</a>
    </div>
  </div>

  <div style="background:rgba(0,229,255,.06);border:1px solid rgba(0,229,255,.15);border-radius:12px;padding:16px;margin-bottom:24px;">
    <b style="color:#00e5ff;">💡 Как отвечать клиенту:</b>
    <p style="color:#9aa0b4;font-size:14px;margin-top:6px;">
      Нажми <b>✉️</b> → выбери почту (или откроется приложение по умолчанию). Письмо — на языке клиента (🇷🇺/🇩🇪).
    </p>
  </div>

  <?php if (!$rows): ?>
    <div class="empty">Пока нет заявок</div>
  <?php else: ?>
    <table>
      <tr>
        <th>ID</th><th>Яз</th><th>Дата</th><th>Email</th><th>MAC</th><th>Фото</th>
        <th>Имя / Тел</th><th>Сообщение</th><th>Действия</th>
      </tr>
      <?php foreach ($rows as $r):
        $lang = $r['lang'] ?? 'ru';
        $flag = ($lang === 'de') ? '🇩🇪' : '🇷🇺';
        $macVal = !empty($r['mac_address']) ? $r['mac_address'] : '00:00:00:00:00:00';

        // Локализованные шаблоны
        if ($lang === 'de') {
            $subj = $macVal;
            $bodyText = "Guten Tag" . ($r['name'] ? ', ' . $r['name'] : '') . "!\n\n"
                      . "Vielen Dank für Ihre Anfrage bei Androzon TV.\n\n"
                      . "Ihre Nachricht:\n«" . $r['message'] . "»\n\n"
                      . "Mit freundlichen Grüßen,\nAndrozon TV\n" . SITE_URL;
        } else {
            $subj = $macVal;
            $bodyText = "Здравствуйте" . ($r['name'] ? ', ' . $r['name'] : '') . "!\n\n"
                      . "Спасибо за обращение в Androzon TV.\n\n"
                      . "Ваше сообщение:\n«" . $r['message'] . "»\n\n"
                      . "С уважением,\nAndrozon TV\n" . SITE_URL;
        }

        $mTo = rawurlencode($r['email']);
        $mSu = rawurlencode($subj);
        $mBo = rawurlencode($bodyText);
        $mailto = 'mailto:' . $r['email'] . '?subject=' . $mSu . '&body=' . $mBo;
      ?>
        <tr id="post-<?= $r['id'] ?>">
          <td><b>#<?= $r['id'] ?></b></td>
          <td style="font-size:22px;"><?= $flag ?></td>
          <td><?= date('d.m.Y H:i', strtotime($r['created_at'])) ?></td>
          <td><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></td>
          <td><code style="background:rgba(0,229,255,.1);padding:3px 6px;border-radius:4px;color:#00e5ff;"><?= e($macVal) ?></code></td>
          <td>
            <?php if (!empty($r['mac_photo'])): ?>
              <a href="<?= UPLOAD_URL.e($r['mac_photo']) ?>" target="_blank"><img src="<?= UPLOAD_URL.e($r['mac_photo']) ?>" class="mac-thumb"></a>
            <?php else: ?>—<?php endif; ?>
          </td>
          <td>
            <?= e($r['name'] ?: '—') ?><br>
            <?php if ($r['phone']): ?><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a><?php endif; ?>
          </td>
          <td class="msg"><?= nl2br(e($r['message'])) ?></td>
          <td>
            <div class="actions">
              <?php if ($r['email']): ?>
                <div class="reply-dropdown">
                  <button type="button" onclick="toggleReplyMenu(<?= $r['id'] ?>); event.stopPropagation();" title="Ответить">✉️</button>
                  <div class="reply-menu" id="replyMenu<?= $r['id'] ?>">
                    <a href="<?= htmlspecialchars($mailto) ?>">📧 Почтовый клиент (mailto)</a>
                    <a href="https://mail.google.com/mail/?view=cm&to=<?= $mTo ?>&su=<?= $mSu ?>&body=<?= $mBo ?>" target="_blank" rel="noopener">🟦 Gmail</a>
                    <a href="https://outlook.live.com/mail/0/deeplink/compose?to=<?= $mTo ?>&subject=<?= $mSu ?>&body=<?= $mBo ?>" target="_blank" rel="noopener">🟧 Outlook</a>
                    <a href="https://e.mail.ru/compose/?to=<?= $mTo ?>&subject=<?= $mSu ?>&body=<?= $mBo ?>" target="_blank" rel="noopener">🔵 Mail.ru</a>
                    <a href="https://mail.yandex.ru/compose?to=<?= $mTo ?>&subj=<?= $mSu ?>&body=<?= $mBo ?>" target="_blank" rel="noopener">🔴 Яндекс</a>
                  </div>
                </div>
              <?php endif; ?>

              <?php if ($r['phone']): ?>
                <a href="https://wa.me/<?= preg_replace('/[^0-9]/','',$r['phone']) ?>?text=<?= rawurlencode($lang==='de' ? 'Guten Tag! Bezüglich Ihrer Anfrage bei Androzon TV.' : 'Здравствуйте! По вашей заявке с Androzon TV.') ?>"
                   target="_blank" title="WhatsApp">💬</a>
              <?php endif; ?>

              <a href="?del=<?= $r['id'] ?>" onclick="return confirm('Удалить?')" title="Удалить">🗑️</a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>

<script>
function toggleReplyMenu(id) {
  var menu = document.getElementById('replyMenu' + id);
  if (!menu) return;
  var wasOpen = menu.classList.contains('open');
  document.querySelectorAll('.reply-menu').forEach(function(el) { el.classList.remove('open'); });
  if (!wasOpen) menu.classList.add('open');
}
document.addEventListener('click', function(e) {
  if (!e.target.closest('.reply-dropdown')) {
    document.querySelectorAll('.reply-menu').forEach(function(el) { el.classList.remove('open'); });
  }
});
</script>
</body></html>