<?php
include __DIR__.'/includes/header.php';
require_once __DIR__.'/includes/mailer.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $formLang = $lang;

    // Автодобавление +49 к немецкому номеру
    $phone = normalizeGermanPhone($phone);

    if (!$email || !$message) {
        header('Location: '.SITE_URL.'/contact.php?err=1'); exit;
    }

    $st = $pdo->prepare("INSERT INTO contacts (name,email,phone,message,mac_address,mac_photo,lang) VALUES (?,?,?,?,?,?,?)");
    $st->execute([$name, $email, $phone, $message, null, null, $formLang]);

    sendNotifyEmail($name, $phone, $email, null, null, $message, 'contact');

    header('Location: '.SITE_URL.'/contact.php?ok=1'); exit;
}

function normalizeGermanPhone($phone) {
    $phone = trim($phone);
    if ($phone === '') return '';
    $clean = preg_replace('/[^0-9+]/', '', $phone);
    if (strpos($clean, '+49') === 0) return $clean;
    if (strpos($clean, '+') === 0) return $clean;
    if (strpos($clean, '0049') === 0) return '+' . substr($clean, 2);
    if (strpos($clean, '0') === 0) return '+49' . substr($clean, 1);
    return '+49' . $clean;
}
?>
<section class="page-head"><div class="container"><h1><?= t('contacts') ?></h1></div></section>
<section class="container" style="padding-bottom:90px;">
  <div class="form-card">
    <?php if (!empty($_GET['ok'])): ?>
      <div class="alert-ok"><?= t('form_ok') ?></div>
    <?php elseif (!empty($_GET['err'])): ?>
      <div class="alert-ok" style="background:rgba(255,85,119,.15);border-color:rgba(255,85,119,.4);color:#ff5577;"><?= t('form_err') ?></div>
    <?php endif; ?>
    <form method="post">
      <div class="form-row"><label><?= t('form_name') ?></label><input name="name"></div>
      <div class="form-row">
        <label><?= t('form_phone') ?></label>
        <input name="phone" id="phoneInput" placeholder="+49 ..." inputmode="tel">
        <small style="color:#9aa0b4;font-size:12px;display:block;margin-top:6px;">
          <?= tf('Формат: <b>+49 176 12345678</b> — если начинается с 0, +49 добавится автоматически',
                'Format: <b>+49 176 12345678</b> — beginnt mit 0, wird +49 automatisch hinzugefügt') ?>
        </small>
      </div>
      <div class="form-row"><label><?= t('form_email') ?></label><input type="email" name="email" required></div>
      <div class="form-row"><label><?= t('form_msg') ?></label><textarea name="message" required></textarea></div>
      <button class="btn" type="submit"><?= t('form_send') ?></button>
    </form>
  </div>
</section>

<script>
(function(){
  var inp = document.getElementById('phoneInput');
  if (!inp) return;
  inp.addEventListener('blur', function(){
    var v = inp.value.trim();
    if (!v) return;
    var clean = v.replace(/[^0-9+]/g, '');
    if (clean.startsWith('+49')) return;
    if (clean.startsWith('+')) return;
    if (clean.startsWith('0049')) { inp.value = '+' + clean.substr(2); return; }
    if (clean.startsWith('0')) { inp.value = '+49' + clean.substr(1); return; }
    inp.value = '+49' + clean;
  });
})();
</script>
<?php include __DIR__.'/includes/footer.php'; ?>