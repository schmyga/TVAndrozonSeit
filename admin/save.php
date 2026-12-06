<?php
require_once __DIR__.'/auth.php';
require_once __DIR__.'/../includes/db.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: dashboard.php'); exit; }
$id = (int)($_POST['id'] ?? 0);

function upFile($field) {
  if (empty($_FILES[$field]['name'])) return null;
  if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0755, true);
  $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
  $allowedVideo = ['mp4','webm','mov'];
  $allowedImg   = ['jpg','jpeg','png','webp','gif'];
  $isVideo = $field==='video';
  if ($isVideo && !in_array($ext,$allowedVideo)) die('Недопустимый формат видео');
  if (!$isVideo && !in_array($ext,$allowedImg)) die('Недопустимый формат картинки');
  $name = uniqid($field.'_',true).'.'.$ext;
  if (!move_uploaded_file($_FILES[$field]['tmp_name'], UPLOAD_DIR.$name)) die('Ошибка загрузки');
  return $name;
}
$video = upFile('video');
$image = upFile('image');
$data = [
  'category'   => $_POST['category'] ?? 'samsung',
  'title_ru'   => $_POST['title_ru'] ?? '',
  'title_de'   => $_POST['title_de'] ?? '',
  'short_ru'   => $_POST['short_ru'] ?? '',
  'short_de'   => $_POST['short_de'] ?? '',
  'content_ru' => $_POST['content_ru'] ?? '',
  'content_de' => $_POST['content_de'] ?? '',
  'video_url'  => $_POST['video_url'] ?? '',
];
if ($id) {
  $sql = "UPDATE posts SET category=:category,title_ru=:title_ru,title_de=:title_de,short_ru=:short_ru,short_de=:short_de,content_ru=:content_ru,content_de=:content_de,video_url=:video_url";
  if ($video) { $sql .= ",video_file=:video_file"; $data['video_file']=$video; }
  if ($image) { $sql .= ",image=:image"; $data['image']=$image; }
  $sql .= " WHERE id=:id"; $data['id']=$id;
  $pdo->prepare($sql)->execute($data);
} else {
  $data['video_file']=$video; $data['image']=$image;
  $pdo->prepare("INSERT INTO posts (category,title_ru,title_de,short_ru,short_de,content_ru,content_de,video_url,video_file,image)
                 VALUES (:category,:title_ru,:title_de,:short_ru,:short_de,:content_ru,:content_de,:video_url,:video_file,:image)")
      ->execute($data);
}
header('Location: dashboard.php');