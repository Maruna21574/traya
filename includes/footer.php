</main>
<footer class="site-footer">
  <div class="wrap">
    <div class="ft-top">
      <div>
        <p class="eyebrow">Máš projekt?</p>
        <a class="ft-mail" href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?><span aria-hidden="true">↗</span></a>
      </div>
      <div class="ft-phones">
        <a href="<?= tel(PHONE_1) ?>"><?= PHONE_1 ?></a>
        <a href="<?= tel(PHONE_2) ?>"><?= PHONE_2 ?></a>
      </div>
    </div>

    <div class="ft-mid">
      <div class="ft-col">
        <h3>Menu</h3>
        <ul>
          <li><a href="<?= BASE ?>/">Domov</a></li>
          <li><a href="<?= BASE ?>/o-nas">O nás</a></li>
          <li><a href="<?= BASE ?>/sluzby">Služby</a></li>
          <li><a href="<?= BASE ?>/spolupraca">Spolupráca</a></li>
          <li><a href="<?= BASE ?>/kontakt">Kontakt</a></li>
        </ul>
      </div>
      <div class="ft-col">
        <h3>Služby</h3>
        <ul>
          <?php foreach ($SERVICES as $s): ?>
          <li><a href="<?= BASE ?>/sluzby#<?= $s['id'] ?>"><?= e($s['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="ft-col">
        <h3>Sledujte nás</h3>
        <ul>
          <li><a href="<?= SOCIAL_IG ?>" target="_blank" rel="noopener">Instagram</a></li>
          <li><a href="<?= SOCIAL_FB ?>" target="_blank" rel="noopener">Facebook</a></li>
          <li><a href="<?= SOCIAL_YT ?>" target="_blank" rel="noopener">YouTube</a></li>
        </ul>
      </div>
    </div>

    <div class="ft-bot">
      <a class="ft-brand" href="<?= BASE ?>/" aria-label="TRA-YA – domov"><img src="<?= BASE ?>/assets/img/logo.png" width="700" height="350" alt="TRA-YA" loading="lazy"></a>
      <span class="ft-copy">© <?= date('Y') ?> TRA-YA. <span>Všetky práva vyhradené.</span></span>
      <a class="ft-top-link" href="#top"><span>Späť hore</span><i aria-hidden="true">↑</i></a>
    </div>
  </div>
</footer>
<script src="<?= BASE ?>/assets/js/main.js?v=6" defer></script>
</body>
</html>
