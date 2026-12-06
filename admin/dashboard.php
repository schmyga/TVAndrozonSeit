<?php
require_once __DIR__.'/auth.php';
require_once __DIR__.'/../includes/db.php';
$posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll();
$newCount = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Dashboard</title>
<link rel="icon" type="image/png" href="<?= LOGO_URL ?>">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.admin-wrap{max-width:1100px;margin:40px auto;padding:0 20px}
.admin-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:26px;gap:20px;flex-wrap:wrap}
.admin-logo{display:flex;align-items:center;gap:12px;font-weight:800;font-size:20px}
.admin-logo img{height:40px;border-radius:8px}
table{width:100%;border-collapse:collapse;background:rgba(255,255,255,.04);border-radius:12px;overflow:hidden}
th,td{padding:14px;text-align:left;border-bottom:1px solid rgba(255,255,255,.06)}
th{background:rgba(0,229,255,.08);color:#00e5ff;font-size:13px;text-transform:uppercase}
td a{color:#00e5ff;margin-right:12px}
.btn-sm{padding:8px 16px;font-size:13px;border-radius:8px;background:linear-gradient(135deg,#00e5ff,#a855f7);color:#0a0a14;font-weight:600;border:0;cursor:pointer;text-decoration:none;display:inline-block}
.badge{background:#ff2d95;color:#fff;font-size:12px;padding:2px 8px;border-radius:20px;margin-left:6px}
</style>
</head><body>
<div class="admin-wrap">
  <div class="admin-head">
    <div class="admin-logo">
      <img src="<?= LOGO_URL ?>" alt="logo">
      <span>Androzon<span style="color:#00e5ff;">TV</span> · Админка</span>
    </div>
    <div>
      <a href="contacts.php" class="btn-sm" style="background:linear-gradient(135deg,#a855f7,#00e5ff);margin-right:8px;">📬 Заявки <?php if ($newCount): ?><span class="badge"><?= $newCount ?></span><?php endif; ?></a>
      <a href="edit.php" class="btn-sm">+ Добавить</a>
      <a href="../index.php" style="margin-left:10px;color:#9aa0b4;">На сайт</a>
      <a href="logout.php" style="margin-left:10px;color:#ff5577;">Выйти</a>
    </div>
  </div>
  <table>
    <tr><th>ID</th><th>Категория</th><th>Заголовок (RU)</th><th>Дата</th><th></th></tr>
    <?php foreach ($posts as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= e($p['category']) ?></td>
        <td><?= e($p['title_ru']) ?></td>
        <td><?= $p['created_at'] ?></td>
        <td>
          <a href="edit.php?id=<?= $p['id'] ?>">✏️</a>
          <a href="delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Удалить?')">🗑️</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
</body></html>