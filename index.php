<?php include __DIR__.'/includes/header.php'; ?>

<section class="hero"><div class="container hero-grid">
  <div>
    <h1><?= t('hero_title') ?></h1>
    <p><?= t('hero_sub') ?></p>
    <a href="#contact" class="btn"><?= t('hero_btn') ?> →</a>
  </div>
  <div class="hero-3d">
    <div class="tv-card">📺</div><div class="tv-card">🔥</div>
    <div class="tv-card">🖥️</div><div class="tv-card">📡</div>
  </div>
</div></section>

<section class="section"><div class="container">
  <h2 class="section-title"><?= t('brands_title') ?></h2>
  <p class="section-sub"><?= tf('Все инструкции по настройке','Alle Einrichtungsanleitungen') ?></p>
  <div class="brand-grid">
    <?php foreach ($CATEGORIES as $slug => $c): ?>
      <a class="brand-card" href="<?= SITE_URL ?>/category.php?c=<?= $slug ?>">
        <span class="brand-icon"><?= $c['icon'] ?></span>
        <h3><?= $c[$lang] ?></h3>
        <p><?= t('watch_more') ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="section"><div class="container">
  <h2 class="section-title"><?= t('why_title') ?></h2>
  <div class="why-grid">
    <div class="why-card"><span class="num">01</span><h3><?= t('why_1_t') ?></h3><p><?= t('why_1_d') ?></p></div>
    <div class="why-card"><span class="num">02</span><h3><?= t('why_2_t') ?></h3><p><?= t('why_2_d') ?></p></div>
    <div class="why-card"><span class="num">03</span><h3><?= t('why_3_t') ?></h3><p><?= t('why_3_d') ?></p></div>
    <div class="why-card"><span class="num">04</span><h3><?= t('why_4_t') ?></h3><p><?= t('why_4_d') ?></p></div>
  </div>
</div></section>

<section class="section" id="contact"><div class="container">
  <h2 class="section-title"><?= t('contacts') ?></h2>
  <div class="form-card">
    <?php if (!empty($_GET['ok'])): ?>
      <div class="alert-ok"><?= t('form_ok') ?></div>
    <?php elseif (!empty($_GET['err'])): ?>
      <div class="alert-ok" style="background:rgba(255,85,119,.15);border-color:rgba(255,85,119,.4);color:#ff5577;"><?= t('form_err') ?></div>
    <?php endif; ?>
    <form method="post" action="<?= SITE_URL ?>/contact.php">
      <div class="form-row"><label><?= t('form_name') ?></label><input name="name"></div>
      <div class="form-row"><label><?= t('form_phone') ?></label><input name="phone"></div>
      <div class="form-row"><label><?= t('form_email') ?></label><input type="email" name="email" required></div>
      <div class="form-row"><label><?= t('form_msg') ?></label><textarea name="message" required></textarea></div>
      <button class="btn" type="submit"><?= t('form_send') ?></button>
    </form>
  </div>
</div></section>
<?php include __DIR__.'/includes/footer.php'; ?>