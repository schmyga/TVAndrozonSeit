<?php
include __DIR__.'/includes/header.php';
$c = $_GET['c'] ?? '';
if (!isset($CATEGORIES[$c])) { header('Location: '.SITE_URL); exit; }
$cat = $CATEGORIES[$c];
$isHelp = ($c === 'help');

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

if ($isHelp && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__.'/includes/mailer.php';

    $name    = trim($_POST['name'] ?? '');
    $phone   = normalizeGermanPhone($_POST['phone'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $mac     = trim($_POST['mac_address'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $formLang = $lang;

    $hasPhoto = !empty($_FILES['mac_photo']['name']);
    if (!$email || !$message || (!$mac && !$hasPhoto)) {
        header('Location: '.SITE_URL.'/category.php?c=help&err=1'); exit;
    }
    if ($mac && !preg_match('/^([0-9A-F]{2}:){5}[0-9A-F]{2}$/i', $mac)) {
        header('Location: '.SITE_URL.'/category.php?c=help&err=mac'); exit;
    }

    $macPhotoName = null; $macPhotoPath = null;
    if ($hasPhoto) {
        if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0755, true);
        $ext = strtolower(pathinfo($_FILES['mac_photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp','heic','heif','pdf'])) {
            $macPhotoName = uniqid('mac_', true) . '.' . $ext;
            $macPhotoPath = UPLOAD_DIR . $macPhotoName;
            if (!move_uploaded_file($_FILES['mac_photo']['tmp_name'], $macPhotoPath)) {
                $macPhotoName = null; $macPhotoPath = null;
            }
        }
    }

    $st = $pdo->prepare("INSERT INTO contacts (name,email,phone,message,mac_address,mac_photo,lang) VALUES (?,?,?,?,?,?,?)");
    $st->execute([$name, $email, $phone, $message, $mac, $macPhotoName, $formLang]);

    sendNotifyEmail($name, $phone, $email, $mac, $macPhotoPath, $message, 'help');

    header('Location: '.SITE_URL.'/category.php?c=help&ok=1'); exit;
}

$st = $pdo->prepare("SELECT * FROM posts WHERE category = ? ORDER BY created_at DESC");
$st->execute([$c]);
$posts = $st->fetchAll();
?>
<section class="page-head"><div class="container">
  <span class="icon"><?= $cat['icon'] ?></span>
  <h1><?= $cat[$lang] ?></h1>
</div></section>

<?php if ($isHelp): ?>
<section class="container" style="padding-bottom:90px;">
  <div class="form-card">
    <p style="color:#9aa0b4;text-align:center;margin-bottom:24px;"><?= t('help_intro') ?></p>

    <?php if (!empty($_GET['ok'])): ?>
      <div class="alert-ok"><?= t('form_ok') ?></div>
    <?php elseif (!empty($_GET['err']) && $_GET['err']==='mac'): ?>
      <div class="alert-ok" style="background:rgba(255,85,119,.15);border-color:rgba(255,85,119,.4);color:#ff5577;"><?= t('form_mac_invalid') ?></div>
    <?php elseif (!empty($_GET['err'])): ?>
      <div class="alert-ok" style="background:rgba(255,85,119,.15);border-color:rgba(255,85,119,.4);color:#ff5577;"><?= t('form_mac_required') ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" id="helpForm">
      <div class="form-row"><label><?= t('form_name') ?></label><input name="name"></div>
      <div class="form-row">
        <label><?= t('form_phone') ?></label>
        <input name="phone" id="helpPhoneInput" placeholder="+49 ..." inputmode="tel">
        <small style="color:#9aa0b4;font-size:12px;display:block;margin-top:6px;">
          <?= tf('Формат: <b>+49 176 12345678</b> — если начинается с 0, +49 добавится автоматически',
                'Format: <b>+49 176 12345678</b> — beginnt mit 0, wird +49 automatisch hinzugefügt') ?>
        </small>
      </div>
      <div class="form-row"><label><?= t('form_email') ?></label><input type="email" name="email" required></div>

      <div class="form-row">
        <label><?= t('form_mac_or_photo') ?></label>
        <input name="mac_address" id="macInput" placeholder="A1:B2:C3:D4:E5:F6" maxlength="17" autocomplete="off" inputmode="text">
        <small style="color:#9aa0b4;font-size:12px;display:block;margin-top:6px;"><?= t('form_mac_hint') ?></small>
      </div>

      <div class="form-row">
        <label><?= t('form_mac_photo') ?></label>
        <input type="file" name="mac_photo" accept="image/*,.pdf" capture="environment">
        <small style="color:#9aa0b4;font-size:12px;display:block;margin-top:6px;"><?= t('form_mac_photo_hint') ?></small>
      </div>

      <div class="form-row"><label><?= t('form_msg') ?></label><textarea name="message" required></textarea></div>
      <button class="btn" type="submit"><?= t('form_send') ?></button>
    </form>
  </div>
</section>

<script>
(function(){
  const input = document.getElementById('macInput');
  if (!input) return;
  input.addEventListener('input', function(e){
    let v = e.target.value.replace(/[^0-9A-Fa-f]/g, '').toUpperCase();
    v = v.substring(0, 12);
    let out = '';
    for (let i = 0; i < v.length; i++) {
      if (i > 0 && i % 2 === 0) out += ':';
      out += v[i];
    }
    e.target.value = out;
  });
})();
(function(){
  var inp = document.getElementById('helpPhoneInput');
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
<?php endif; ?>

<section class="container">
  <?php if (!$posts && !$isHelp): ?>
    <p style="text-align:center;color:#9aa0b4;padding:60px 0;"><?= t('no_posts') ?></p>
  <?php elseif ($posts): ?>
    <h2 class="section-title" style="font-size:24px;margin-bottom:20px;"><?= tf('Инструкции','Anleitungen') ?></h2>
    <div class="posts-grid">
      <?php foreach ($posts as $p): ?>
        <a class="post-card" href="<?= SITE_URL ?>/post.php?id=<?= $p['id'] ?>">
          <div class="post-thumb">
            <?php if ($p['image']): ?><img src="<?= UPLOAD_URL.e($p['image']) ?>" alt="">
            <?php else: ?><?= $cat['icon'] ?><?php endif; ?>
          </div>
          <div class="post-body">
            <h3><?= e(tf($p['title_ru'],$p['title_de'])) ?></h3>
            <p class="short"><?= e(tf($p['short_ru'],$p['short_de'])) ?></p>
            <span class="read"><?= t('read_more') ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php include __DIR__.'/includes/footer.php'; ?>