<?php
include __DIR__.'/includes/header.php';
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$st->execute([$id]);
$p = $st->fetch();
if (!$p) { header('Location: '.SITE_URL); exit; }
$title = tf($p['title_ru'], $p['title_de']);
$content = tf($p['content_ru'], $p['content_de']);

function embedVideo($url) {
    $url = trim($url); if ($url === '') return null;
    if (preg_match('~\.(mp4|webm|mov|m4v)(\?.*)?$~i', $url)) return ['type'=>'file','src'=>$url];
    if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/|v/)|youtu\.be/)([\w-]{6,})~i', $url, $m))
        return ['type'=>'iframe','src'=>'https://www.youtube.com/embed/'.$m[1]];
    if (preg_match('~vimeo\.com/(?:video/)?(\d+)~i', $url, $m))
        return ['type'=>'iframe','src'=>'https://player.vimeo.com/video/'.$m[1]];
    if (preg_match('~(?:vk\.com|vkvideo\.ru)/video(-?\d+)_(\d+)~i', $url, $m))
        return ['type'=>'iframe','src'=>'https://vk.com/video_ext.php?oid='.$m[1].'&id='.$m[2].'&hd=2'];
    if (preg_match('~rutube\.ru/(?:video|play/embed)/([\w]+)~i', $url, $m))
        return ['type'=>'iframe','src'=>'https://rutube.ru/play/embed/'.$m[1]];
    if (preg_match('~dailymotion\.com/video/([\w]+)~i', $url, $m))
        return ['type'=>'iframe','src'=>'https://www.dailymotion.com/embed/video/'.$m[1]];
    if (preg_match('~facebook\.com/.+/videos/~i', $url))
        return ['type'=>'iframe','src'=>'https://www.facebook.com/plugins/video.php?href='.urlencode($url)];
    if (preg_match('~instagram\.com/(?:reel|p|tv)/([\w-]+)~i', $url, $m))
        return ['type'=>'iframe','src'=>'https://www.instagram.com/p/'.$m[1].'/embed/'];
    if (strpos($url, '<iframe') !== false) return ['type'=>'raw','html'=>$url];
    if (preg_match('~/(embed|player|video_ext)~i', $url)) return ['type'=>'iframe','src'=>$url];
    return ['type'=>'link','src'=>$url];
}
?>
<article class="post-view container">
  <a href="<?= SITE_URL ?>/category.php?c=<?= e($p['category']) ?>" style="color:#9aa0b4;"><?= t('back') ?></a>
  <h1 style="margin-top:16px;"><?= e($title) ?></h1>
  <?php if ($p['video_file']): ?>
    <div class="video-wrap"><video controls preload="metadata" <?= $p['image'] ? 'poster="'.UPLOAD_URL.e($p['image']).'"' : '' ?>>
      <source src="<?= UPLOAD_URL.e($p['video_file']) ?>" type="video/mp4"></video></div>
  <?php elseif ($p['video_url']):
    $v = embedVideo($p['video_url']);
    if ($v): ?>
      <div class="video-wrap">
        <?php if ($v['type']==='file'): ?>
          <video controls preload="metadata" <?= $p['image'] ? 'poster="'.UPLOAD_URL.e($p['image']).'"' : '' ?>>
            <source src="<?= e($v['src']) ?>" type="video/mp4"></video>
        <?php elseif ($v['type']==='iframe'): ?>
          <iframe src="<?= e($v['src']) ?>" allowfullscreen allow="autoplay; encrypted-media; picture-in-picture" loading="lazy"></iframe>
        <?php elseif ($v['type']==='raw'): ?><?= $v['html'] ?>
        <?php elseif ($v['type']==='link'): ?>
          <div style="display:flex;align-items:center;justify-content:center;height:100%;padding:30px;">
            <a href="<?= e($v['src']) ?>" target="_blank" class="btn" rel="noopener">▶ <?= tf('Смотреть','Ansehen') ?></a>
          </div>
        <?php endif; ?>
      </div>
    <?php endif;
  endif; ?>
  <div class="content"><?= $content ?></div>
</article>
<?php include __DIR__.'/includes/footer.php'; ?>