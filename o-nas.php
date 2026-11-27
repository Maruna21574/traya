<?php
$page = 'about';
$title = 'O nás | TRA-YA';
$desc = 'TRA-YA je kreatívne štúdio pre videoprodukciu, grafický dizajn, marketingový obsah a správu sociálnych sietí. Poznaj náš prístup.';
require __DIR__ . '/includes/header.php';
$P = BASE . '/assets/img/projects/';
$fields = ['Šport', 'Koncerty', 'Festivaly', 'Hotely', 'Reality', 'Podcasty', 'Videoklipy', 'Sociálne siete', 'Reklama'];
?>
<section class="coll-hero about-hero" style="--bg:url('<?= $P ?>h2.jpg')">
  <div class="wrap">
    <p class="eyebrow">O nás</p>
    <h1>Kreatívci, ktorí to <span class="hl">myslia vážne.</span></h1>
    <p class="lead">Sme štúdio pre značky, firmy aj jednotlivcov. Spájame video, dizajn a marketing tak, aby spolu fungovali.</p>
    <div class="cta-row">
      <a class="btn btn-or" href="<?= BASE ?>/kontakt">Ozvi sa nám</a>
      <a class="btn btn-ghost" href="<?= BASE ?>/spolupraca">Pozri našu prácu</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap about-intro">
    <h2 class="statement reveal">Nepredávame šablóny. <span class="hl">Vymýšľame riešenia.</span></h2>
    <div class="reveal">
      <p>Tvoríme videá, vizuály a obsah pre sociálne siete. Staráme sa o profily, plánujeme obsah a pomáhame s online reklamou.</p>
      <p>Všetko dostaneš od jedného tímu, takže komunikácia je jednoduchá a výsledok jednotný. Každý projekt je na mieru, pre konkrétnu značku a konkrétny cieľ.</p>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="wrap about-mosaic">
    <a class="am am1 reveal" href="<?= $P ?>p10.jpg" data-lightbox><img src="<?= $P ?>p10.jpg" alt="" loading="lazy"></a>
    <a class="am am2 reveal" href="<?= $P ?>p07.jpg" data-lightbox><img src="<?= $P ?>p07.jpg" alt="" loading="lazy"></a>
    <a class="am am3 reveal" href="<?= $P ?>p17.jpg" data-lightbox><img src="<?= $P ?>p17.jpg" alt="" loading="lazy"></a>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="wrap">
    <header class="sec-head reveal"><h2>Čo robíme</h2><a class="link-arrow" href="<?= BASE ?>/sluzby">Všetky služby</a></header>
    <div class="pillars">
      <?php foreach (array_slice($SERVICES, 0, 4) as $i => $s): ?>
      <a class="pillar reveal" href="<?= BASE ?>/sluzby#<?= $s['id'] ?>">
        <span class="mono"><?= sprintf('%02d', $i + 1) ?></span>
        <h3><?= e($s['title']) ?></h3>
        <p><?= e($s['lead']) ?></p>
        <span class="p-arrow" aria-hidden="true">↗</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="fields" aria-label="Oblasti">
  <div class="fields-track" aria-hidden="true">
    <?php for ($r = 0; $r < 2; $r++): foreach ($fields as $f): ?><span><?= e($f) ?></span><i></i><?php endforeach; endfor; ?>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <header class="sec-head reveal"><h2>Na čom si zakladáme</h2></header>
    <ul class="vrows">
      <li class="reveal"><span class="mono">01</span><h3>Silná vizuálna komunikácia</h3><p>Obsah, ktorý zaujme a prinesie výsledky.</p></li>
      <li class="reveal"><span class="mono">02</span><h3>Partnerský prístup</h3><p>Nie sme dodávateľ, ale súčasť tvojho tímu.</p></li>
      <li class="reveal"><span class="mono">03</span><h3>Rýchlosť a spoľahlivosť</h3><p>Dohodnuté termíny dodržiavame.</p></li>
    </ul>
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

<section class="cta">
  <div class="wrap reveal">
    <a class="cta-big" href="<?= BASE ?>/kontakt">Chceš vedieť viac<span>?</span></a>
    <div class="cta-row">
      <a class="btn btn-or" href="<?= BASE ?>/kontakt">Kontaktuj nás</a>
      <a class="btn btn-ghost" href="<?= BASE ?>/sluzby">Pozri služby</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
