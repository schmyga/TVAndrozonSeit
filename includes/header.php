<?php
require_once __DIR__ . '/gate.php';   // ЗАЩИТА ПАРОЛЕМ
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../lang.php';
$page = basename($_SERVER['PHP_SELF'], '.php');
$cat_get = $_GET['c'] ?? '';
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e(SITE_NAME) ?> — <?= t('hero_title') ?></title>
<meta name="description" content="<?= e(t('hero_sub')) ?>">
<link rel="icon" type="image/png" href="<?= LOGO_URL ?>">
<link rel="apple-touch-icon" href="<?= LOGO_URL ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a href="<?= SITE_URL ?>/index.php" class="logo">
      <img src="<?= LOGO_URL ?>" alt="<?= e(SITE_NAME) ?>" class="logo-img">
      <span class="logo-text">Androzon<span class="logo-accent">TV</span></span>
    </a>
    <nav class="main-nav" id="mainNav">
      <a href="<?= SITE_URL ?>/index.php" class="<?= $page=='index'?'active':'' ?>"><?= t('home') ?></a>
      <?php foreach ($CATEGORIES as $slug => $c): ?>
        <a href="<?= SITE_URL ?>/category.php?c=<?= $slug ?>" class="<?= ($page=='category' && $cat_get==$slug)?'active':'' ?>"><?= $c['icon'] ?> <?= $c[$lang] ?></a>
      <?php endforeach; ?>
      <a href="<?= SITE_URL ?>/contact.php" class="<?= $page=='contact'?'active':'' ?>"><?= t('contacts') ?></a>
    </nav>
    <div class="nav-right">
      <div class="lang-switch">
        <a href="?lang=ru" class="<?= $lang=='ru'?'on':'' ?>">RU</a><span>/</span>
        <a href="?lang=de" class="<?= $lang=='de'?'on':'' ?>">DE</a>
      </div>
      <button class="burger" id="burger" aria-label="menu"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
<main>