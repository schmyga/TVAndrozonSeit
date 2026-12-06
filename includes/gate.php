<?php
// ============================================
// ПАРОЛЬ НА САЙТ
// ============================================
if (session_status() === PHP_SESSION_NONE) session_start();

$SITE_PASS = '7777';

$authorized = !empty($_SESSION['site_ok']);

// Выход
if (isset($_GET['site_logout'])) {
    unset($_SESSION['site_ok']);
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

// Обработка пароля
$gateError = '';
if (!$authorized && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['site_pass'])) {
    if ($_POST['site_pass'] === $SITE_PASS) {
        $_SESSION['site_ok'] = true;
        $authorized = true;
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    } else {
        $gateError = 'Неверный пароль';
    }
}

if (!$authorized) {
    $logoUrl = 'assets/img/logo.png';
    ?><!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Вход на сайт — Androzon TV</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:system-ui,-apple-system,sans-serif;background:linear-gradient(135deg,#0a0a14 0%,#10102a 100%);color:#fff;display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px}
.gate-box{max-width:420px;width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:40px 32px;text-align:center;box-shadow:0 30px 80px rgba(0,229,255,.15)}
.gate-logo{height:70px;margin:0 auto 20px;border-radius:12px;display:block}
h1{font-size:26px;font-weight:800;margin-bottom:8px;color:#00e5ff}
p.sub{color:#9aa0b4;font-size:14px;margin-bottom:26px}
input{width:100%;padding:16px;background:rgba(0,0,0,.4);border:1px solid rgba(255,255,255,.12);border-radius:12px;color:#ffffff;font-size:20px;text-align:center;letter-spacing:6px;font-weight:700;-webkit-text-fill-color:#ffffff}
input:focus{outline:0;border-color:#00e5ff;box-shadow:0 0 0 4px rgba(0,229,255,.15)}
input::placeholder{color:#5a6078;letter-spacing:4px}
button{width:100%;margin-top:16px;padding:16px;background:linear-gradient(135deg,#00e5ff,#a855f7);color:#0a0a14;font-weight:700;font-size:16px;border:0;border-radius:100px;cursor:pointer;transition:transform .2s;font-family:inherit}
button:hover{transform:translateY(-2px)}
.err{color:#ff5577;margin-bottom:16px;font-size:14px;background:rgba(255,85,119,.1);padding:10px;border-radius:8px;border:1px solid rgba(255,85,119,.3)}
.tip{color:#5a6078;font-size:12px;margin-top:20px}
</style>
</head>
<body>
<div class="gate-box">
  <img src="<?= htmlspecialchars($logoUrl) ?>" class="gate-logo" alt="Androzon TV" onerror="this.style.display='none'">
  <h1>Androzon TV</h1>
  <p class="sub">Введите пароль для доступа к сайту</p>

  <?php if ($gateError): ?>
    <div class="err"><?= htmlspecialchars($gateError) ?></div>
  <?php endif; ?>

  <form method="post">
    <input type="password" name="site_pass" required autofocus inputmode="numeric" placeholder="••••" maxlength="10">
    <button type="submit">Войти на сайт</button>
  </form>

  <p class="tip">Защищено паролем</p>
</div>
</body>
</html>
<?php
    exit;
}
