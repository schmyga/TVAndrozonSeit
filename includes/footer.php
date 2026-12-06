</main>
<footer class="site-footer">
  <div class="container">
    <div class="foot-grid">
      <div>
        <div class="logo">
          <img src="<?= LOGO_URL ?>" alt="<?= e(SITE_NAME) ?>" class="logo-img">
          <span class="logo-text">Androzon<span class="logo-accent">TV</span></span>
        </div>
        <p class="muted" style="margin-top:12px;"><?= tf('IPTV и настройка телевизоров и приставок.','IPTV & Einrichtung von TVs und Boxen.') ?></p>
      </div>
      <div>
        <h4><?= tf('Услуги','Dienste') ?></h4>
        <?php foreach ($CATEGORIES as $slug => $c): ?>
          <a href="<?= SITE_URL ?>/category.php?c=<?= $slug ?>"><?= $c[$lang] ?></a>
        <?php endforeach; ?>
      </div>
      <div>
        <h4><?= tf('Контакты','Kontakt') ?></h4>
        <a href="mailto:admin@tv.androzon.de">admin@tv.androzon.de</a>
        <a href="<?= SITE_URL ?>/contact.php"><?= t('contacts') ?></a>
        <a href="?site_logout=1" style="color:#ff5577;font-size:12px;margin-top:10px;"><?= tf('Выйти','Abmelden') ?></a>
      </div>
    </div>
    <div class="copy">© <?= date('Y') ?> Androzon TV. <?= tf('Все права защищены.','Alle Rechte vorbehalten.') ?></div>
  </div>
</footer>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body></html>