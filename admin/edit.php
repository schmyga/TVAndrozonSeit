<?php
require_once __DIR__.'/auth.php';
require_once __DIR__.'/../includes/db.php';
$id = (int)($_GET['id'] ?? 0);
$post = ['category'=>'samsung','title_ru'=>'','title_de'=>'','short_ru'=>'','short_de'=>'','content_ru'=>'','content_de'=>'','video_file'=>'','video_url'=>'','image'=>''];
if ($id) { $st=$pdo->prepare("SELECT * FROM posts WHERE id=?"); $st->execute([$id]); $post = $st->fetch() ?: $post; }
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title><?= $id?'Редактировать':'Добавить' ?></title>
<link rel="icon" type="image/png" href="<?= LOGO_URL ?>">
<link rel="stylesheet" href="../assets/css/style.css">
<style>.admin-wrap{max-width:900px;margin:40px auto;padding:0 20px}.two{display:grid;grid-template-columns:1fr 1fr;gap:16px}@media(max-width:700px){.two{grid-template-columns:1fr}}.admin-logo{display:flex;align-items:center;gap:12px;font-weight:800;font-size:20px;margin-bottom:24px}.admin-logo img{height:40px;border-radius:8px}</style>
</head><body>
<div class="admin-wrap">
<div class="admin-logo">
  <img src="<?= LOGO_URL ?>" alt="logo">
  <span><?= $id?'✏️ Редактировать':'➕ Добавить инструкцию' ?></span>
</div>
<form method="post" action="save.php" enctype="multipart/form-data" class="form-card" style="max-width:100%;">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="form-row"><label>Категория</label>
    <select name="category" style="width:100%;padding:14px;background:rgba(0,0,0,.3);border:1px solid rgba(255,255,255,.08);border-radius:12px;color:#fff;">
      <?php foreach($CATEGORIES as $slug=>$c): ?>
        <option value="<?= $slug ?>" <?= $post['category']==$slug?'selected':'' ?>><?= $c['ru'] ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="two">
    <div class="form-row"><label>Заголовок (RU)</label><input name="title_ru" value="<?= e($post['title_ru']) ?>" required></div>
    <div class="form-row"><label>Titel (DE)</label><input name="title_de" value="<?= e($post['title_de']) ?>" required></div>
  </div>
  <div class="two">
    <div class="form-row"><label>Краткое описание (RU)</label><textarea name="short_ru"><?= e($post['short_ru']) ?></textarea></div>
    <div class="form-row"><label>Kurzbeschreibung (DE)</label><textarea name="short_de"><?= e($post['short_de']) ?></textarea></div>
  </div>
  <div class="two">
    <div class="form-row"><label>Текст (RU) — HTML разрешён (ссылки, картинки, скачивание)</label><textarea name="content_ru" style="min-height:220px;"><?= e($post['content_ru']) ?></textarea></div>
    <div class="form-row"><label>Anleitung (DE) — HTML erlaubt</label><textarea name="content_de" style="min-height:220px;"><?= e($post['content_de']) ?></textarea></div>
  </div>
  <div class="form-row">
    <label>Ссылка на видео (YouTube, VK, RuTube, Vimeo, Dailymotion, FB, IG, .mp4)</label>
    <input name="video_url" value="<?= e($post['video_url']) ?>" placeholder="https://youtu.be/... или https://vk.com/video... или https://site.com/video.mp4">
  </div>
  <div class="form-row"><label>ИЛИ загрузить видео (MP4, до 200 МБ)</label>
    <input type="file" name="video" accept="video/mp4,video/webm">
    <?php if($post['video_file']): ?><p style="color:#00e5ff;margin-top:8px;">Текущее: <?= e($post['video_file']) ?></p><?php endif; ?>
  </div>
  <div class="form-row"><label>Превью (картинка)</label>
    <input type="file" name="image" accept="image/*">
    <?php if($post['image']): ?><img src="<?= UPLOAD_URL.e($post['image']) ?>" style="max-width:200px;margin-top:10px;border-radius:8px;"><?php endif; ?>
  </div>
  <button class="btn" type="submit">Сохранить</button>
  <a href="dashboard.php" style="margin-left:16px;color:#9aa0b4;">Отмена</a>
</form>
<div style="margin-top:40px;padding:20px;background:rgba(0,229,255,.06);border-radius:12px;border:1px solid rgba(0,229,255,.15);">
  <h3 style="margin-bottom:10px;color:#00e5ff;font-size:16px;">💡 Как добавить ссылку на скачивание</h3>
  <p style="color:#9aa0b4;font-size:14px;margin-bottom:8px;">В поле «Текст» вставь HTML:</p>
  <pre style="background:rgba(0,0,0,.4);padding:12px;border-radius:8px;font-size:12px;overflow-x:auto;color:#00e5ff;">&lt;p&gt;&lt;a href="https://example.com/file.zip" target="_blank"&gt;📥 Скачать прошивку&lt;/a&gt;&lt;/p&gt;</pre>
</div>
</div></body></html>