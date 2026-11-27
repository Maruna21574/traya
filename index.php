<?php
$page = 'home';
$title = 'TRA-YA | Kreatívne štúdio – video, dizajn, sociálne siete';
require __DIR__ . '/includes/header.php';

$P = BASE . '/assets/img/projects/';
$svcImg = ['video' => 'p10', 'social' => 'p01', 'dizajn' => 'p14', 'marketing' => 'p15', 'podcast' => 'p17', '3d' => 'p21'];
$works = [
  ['p07', 'Nitra Knights', 'Šport'],
  ['p06', 'Králi ulice', 'Galavečer'],
  ['p10', 'Koncerty a festivaly', 'Eventy'],
  ['p18', 'Hudobné videoklipy', 'Videoklipy'],
  ['p14', 'Prosto House', 'Promo video'],
  ['p15', 'Reklamný spot', 'Reklama'],
];
$clientNames = [
  ['Slížovica (Horkýže Slíže)', 'Koncert'], ['HC Slovan Bratislava', 'Hokej'], ['Rytmus & Košický orchester', 'Koncert'],
  ['Králi ulice', 'Bojové športy'], ['Nitra Knights', 'Americký futbal'],
];
$slides = ['p10', 'p07', 'p18', 'p20', 'p22', 'p19', 'p17', 'p14'];
?>
<section class="hero">
  <div class="hero-bg" aria-hidden="true">
    <video class="hero-video" autoplay muted loop playsinline preload="auto" poster="<?= BASE ?>/assets/video/hero-poster.jpg">
      <source src="<?= BASE ?>/assets/video/hero.mp4" type="video/mp4">
    </video>
  </div>

  <div class="wrap hero-copy">
    <p class="eyebrow">Kreatívne štúdio</p>
    <h1><span class="l">Robíme obsah,</span> <span class="l">ktorý <span class="hl">sa nedá&nbsp;prehliadnuť.</span></span></h1>
    <div class="hero-row">
      <p class="lead">Video, dizajn, sociálne siete a reklama na jednom mieste. Od nápadu po hotový výsledok.</p>
      <div class="cta-row">
        <a class="btn btn-or" href="<?= BASE ?>/kontakt">Ozvi sa nám</a>
        <a class="btn btn-ghost" href="<?= BASE ?>/sluzby">Čo ponúkame</a>
      </div>
    </div>
  </div>

  <div class="hero-bar" aria-hidden="true"></div>
</section>

<section class="section">
  <div class="wrap intro-grid">
    <h2 class="statement reveal">Video, dizajn a marketing, <span class="hl">ktoré spolu fungujú.</span></h2>
    <div class="reveal">
      <p>Sme štúdio pre značky, firmy aj jednotlivcov. Spájame video, dizajn a marketing tak, aby spolu fungovali.</p>
      <a class="link-arrow" href="<?= BASE ?>/o-nas">O nás</a>
    </div>
  </div>
</section>

<section class="section" id="sluzby" style="padding-top:0">
  <div class="wrap">
    <header class="sec-head reveal">
      <h2>Služby</h2>
      <a class="link-arrow" href="<?= BASE ?>/sluzby">Detail všetkých služieb</a>
    </header>
    <div class="svc-acc reveal">
      <?php foreach ($SERVICES as $i => $s): ?>
      <a class="svc-p<?= $i === 0 ? ' on' : '' ?><?= !empty($s['soon']) ? ' soon' : '' ?>" href="<?= BASE ?>/sluzby#<?= $s['id'] ?>">
        <img src="<?= $P . ($svcImg[$s['id']] ?? 'p10') ?>.jpg" alt="" loading="lazy">
        <span class="p-num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <span class="p-vert"><?= e($s['title']) ?></span>
        <div class="p-open">
          <h3><?= e($s['title']) ?><?php if (!empty($s['soon'])): ?> <span class="tag">Čoskoro</span><?php endif; ?></h3>
          <p><?= e($s['lead']) ?></p>
          <ul>
            <?php foreach (array_slice($s['items'], 0, 3) as $it): ?><li><?= e($it) ?></li><?php endforeach; ?>
          </ul>
          <span class="p-go" aria-hidden="true">↗</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="wrap">
    <header class="sec-head reveal">
      <h2>Naša práca</h2>
      <a class="link-arrow" href="<?= BASE ?>/spolupraca">Pozri všetky projekty</a>
    </header>
    <div class="works">
      <?php foreach ($works as [$img, $name, $tag]): ?>
      <a class="work reveal" href="<?= BASE ?>/spolupraca">
        <div class="work-img"><img src="<?= $P . $img ?>.jpg" alt="<?= e(t($name)) ?>" loading="lazy"></div>
        <div class="work-cap"><b><?= e($name) ?></b><span><?= e($tag) ?></span></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="wrap">
    <header class="sec-head reveal"><h2>Klienti</h2></header>
    <div class="clients-grid">
      <?php foreach ($clientNames as [$n, $t]): ?>
      <div class="client reveal"><small><?= e($t) ?></small><?= e($n) ?></div>
      <?php endforeach; ?>
      <div class="client reveal"><small>&nbsp;</small>a ďalší…</div>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="wrap">
    <header class="sec-head reveal"><h2>Ako pracujeme</h2></header>
    <div class="steps4">
      <div class="step reveal"><span class="mono">01</span><h3>Rozhovor.</h3><p>Povieš nám, čo potrebuješ a aký máš cieľ.</p></div>
      <div class="step reveal"><span class="mono">02</span><h3>Návrh.</h3><p>Pripravíme koncept a jasnú ponuku.</p></div>
      <div class="step reveal"><span class="mono">03</span><h3>Tvorba.</h3><p>Natáčame, strihame, navrhujeme.</p></div>
      <div class="step reveal"><span class="mono">04</span><h3>Výsledok.</h3><p>Odovzdáme hotový obsah a pomôžeme ho nasadiť.</p></div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/reviews-block.php'; ?>

<section class="cta">
  <div class="wrap reveal">
    <a class="cta-big" href="<?= BASE ?>/kontakt">Poďme spolu niečo vytvoriť<span>.</span></a>
    <p class="lead">Individuálne zákazky aj mesačné balíčky. Napíš alebo zavolaj, nezáväzne sa porozprávame.</p>
    <div class="cta-row">
      <a class="btn btn-or" href="<?= BASE ?>/kontakt">Napísať správu</a>
      <a class="btn btn-ghost" href="<?= tel(PHONE_1) ?>"><?= PHONE_1 ?></a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
