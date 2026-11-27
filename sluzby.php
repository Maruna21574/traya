<?php
$page = 'services';
$title = 'Služby | TRA-YA';
$desc = 'Videoprodukcia, sociálne siete, grafický dizajn, online marketing a podcastové štúdio. Individuálne zákazky aj mesačné balíčky.';
require __DIR__ . '/includes/header.php';
$P = BASE . '/assets/img/projects/';
$svcImg = ['video' => 'p10', 'social' => 'p01', 'dizajn' => 'p14', 'marketing' => 'p15', 'podcast' => 'p17', '3d' => 'p21'];
?>
<section class="page-head">
  <div class="wrap">
    <p class="eyebrow">Služby</p>
    <h1>Čo pre teba <span class="hl">vieme urobiť.</span></h1>
    <p class="lead">Individuálne zákazky aj mesačné balíčky. Povedz nám, čo potrebuješ.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="wrap">
    <?php foreach ($SERVICES as $i => $s): ?>
    <article class="svc-row reveal" id="<?= $s['id'] ?>">
      <img src="<?= $P . ($svcImg[$s['id']] ?? 'p10') ?>.jpg" alt="<?= e($s['title']) ?>" loading="lazy">
      <div>
        <span class="mono muted"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <h2><?= e($s['title']) ?> <?php if (!empty($s['soon'])): ?><span class="tag">Čoskoro</span><?php endif; ?></h2>
        <p class="muted"><?= e($s['lead']) ?></p>
        <ul class="ticks">
          <?php foreach ($s['items'] as $it): ?><li><?= e($it) ?></li><?php endforeach; ?>
        </ul>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="cta">
  <div class="wrap reveal">
    <a class="cta-big" href="<?= BASE ?>/kontakt">Nevieš, čo potrebuješ<span>?</span></a>
    <p class="lead">Ozvi sa a spoločne vyberieme to najlepšie.</p>
    <div class="cta-row"><a class="btn btn-or" href="<?= BASE ?>/kontakt">Ozvi sa nám</a></div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
