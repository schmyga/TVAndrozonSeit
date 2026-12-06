<?php
require_once __DIR__.'/../includes/config.php';
if (session_status()===PHP_SESSION_NONE) session_start();
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  if ($_POST['login']===ADMIN_LOGIN && password_verify($_POST['pass'], ADMIN_PASS_HASH)) {
    $_SESSION['admin']=true; header('Location: dashboard.php'); exit;
  }
  $err='Неверный логин или пароль';
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Admin Login</title>
<link rel="icon" type="image/png" href="<?= LOGO_URL ?>">
<link rel="stylesheet" href="../assets/css/style.css"></head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;">
<div class="form-card" style="width:100%;max-width:400px;text-align:center;">
  <img src="<?= LOGO_URL ?>" style="height:80px;margin:0 auto 20px;border-radius:12px;">
  <h2 style="margin-bottom:20px;">Androzon Admin</h2>
  <?php if($err): ?><div style="color:#ff5577;margin-bottom:14px;"><?= $err ?></div><?php endif; ?>
  <form method="post" style="text-align:left;">
    <div class="form-row"><label>Логин</label><input name="login" required></div>
    <div class="form-row"><label>Пароль</label><input type="password" name="pass" required></div>
    <button class="btn" type="submit" style="width:100%;justify-content:center;">Войти</button>
  </form>
</div></body></html>