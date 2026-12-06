<?php
require_once __DIR__.'/auth.php';
require_once __DIR__.'/../includes/db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
  $st = $pdo->prepare("SELECT video_file, image FROM posts WHERE id=?");
  $st->execute([$id]); $p = $st->fetch();
  if ($p) {
    if ($p['video_file'] && file_exists(UPLOAD_DIR.$p['video_file'])) @unlink(UPLOAD_DIR.$p['video_file']);
    if ($p['image'] && file_exists(UPLOAD_DIR.$p['image'])) @unlink(UPLOAD_DIR.$p['image']);
  }
  $pdo->prepare("DELETE FROM posts WHERE id=?")->execute([$id]);
}
header('Location: dashboard.php');