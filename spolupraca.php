<?php
$page = 'collab';
$title = 'Spolupráca a referencie | TRA-YA';
$desc = 'Pozri, čo sme urobili pre HC Slovan Bratislava, Nitra Knights, Rytmus & Košický orchester, Králi ulice a ďalších. Videoprodukcia, sociálne siete, eventy.';
require __DIR__ . '/includes/header.php';

$P = BASE . '/assets/img/projects/';
$names = ['Slížovica (Horkýže Slíže)', 'HC Slovan Bratislava', 'Rytmus & Košický orchester', 'Králi ulice', 'Nitra Knights'];

// [obrázok(y), značka, názov, popis, služby]
$cases = [
  [['p07', 'p08', 'p09'], 'Americký futbal', 'Nitra Knights', 'Oficiálna videoprodukcia pre tím amerického futbalu.', ['Videoprodukcia', 'Športový obsah']],
  [['p23'], 'Hokej', 'HC Slovan Bratislava', 'Športové videá a promo obsah.', ['Videoprodukcia', 'Promo videá']],
  [['p11'], 'Koncert', 'Rytmus & Košický orchester', 'Špeciálny koncertný projekt.', ['Videoprodukcia', 'Eventy']],
  [['p06'], 'Bojové športy', 'Králi ulice', 'Video z galavečera bojových športov.', ['Videoprodukcia', 'Aftermovie']],
  [['p12', 'p13'], 'Festival', 'Slížovica (Horkýže Slíže)', 'Nakrúcanie festivalu.', ['Videoprodukcia', 'Aftermovie']],
];
$social = range(1, 5);
$more = range(14, 22);
?>
<section class="coll-hero" style="--bg:url('<?= $P ?>p10.jpg')">
  <div class="wrap">
    <p class="eyebrow">Spolupráca</p>
    <h1>Naša práca hovorí <span class="hl">za nás.</span></h1>
    <p class="lead">Hokej, americký futbal, festivaly, koncerty aj mesačná správa sociálnych sietí. Pozri, čo sme urobili pre ostatných. Spravíme to aj pre teba.</p>
    <div class="cta-row">
      <a class="btn btn-or" href="<?= BASE ?>/kontakt">Chcem ponuku</a>
      <a class="btn btn-ghost" href="#projekty">Pozri projekty</a>
    </div>
  </div>
</section>

<section class="names" id="klienti" aria-label="Klienti">
  <div class="names-track" aria-hidden="true">
    <?php for ($r = 0; $r < 2; $r++): foreach ($names as $n): ?><span><?= e($n) ?></span><i></i><?php endforeach; endfor; ?>
  </div>
</section>

<section class="section" id="projekty">
  <div class="wrap">
    <header class="sec-head reveal"><h2>Vybrané projekty</h2></header>
    <div class="cases">
      <?php foreach ($cases as $i => [$imgs, $tag, $name, $text, $svc]): ?>
      <article class="case reveal<?= $i % 2 ? ' rev-row' : '' ?>">
        <div class="case-media<?= count($imgs) > 1 ? ' multi' : '' ?>">
          <?php foreach ($imgs as $k => $im): ?>
          <a class="cm cm<?= $k ?>" href="<?= $P . $im ?>.jpg" data-lightbox><img src="<?= $P . $im ?>.jpg" alt="<?= e(t($name)) ?>" loading="lazy"></a>
          <?php endforeach; ?>
        </div>
        <div class="case-info">
          <span class="case-num"><?= sprintf('%02d', $i + 1) ?></span>
          <p class="case-tag"><?= e($tag) ?></p>
          <h3><?= e($name) ?></h3>
          <p class="case-text"><?= e($text) ?></p>
          <ul class="case-svc"><?php foreach ($svc as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul>
          <a class="link-arrow" href="<?= BASE ?>/kontakt">Chcem niečo podobné</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section social-band">
  <div class="wrap social-top">
    <div class="reveal">
      <p class="eyebrow">Sociálne siete</p>
      <h2>Správa sociálnych sietí, ktorá drží značku v hre.</h2>
    </div>
    <div class="reveal">
      <p class="muted">Pre viacerých klientov zabezpečujeme mesačný obsah, dlhodobý rast a konzistentnú komunikáciu značky.</p>
      <a class="link-arrow" href="<?= BASE ?>/kontakt">Chcem pravidelný obsah</a>
    </div>
  </div>
  <div class="social-strip">
    <?php foreach ($social as $n): $f = sprintf('p%02d.jpg', $n); ?>
    <a class="ss" href="<?= $P . $f ?>" data-lightbox><img src="<?= $P . $f ?>" alt="<?= e(t('Správa sociálnych sietí')) ?> – <?= e(t('ukážka')) ?> <?= $n ?>" loading="lazy"></a>
    <?php endforeach; ?>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <header class="sec-head reveal">
      <h2>A ďalšie projekty</h2>
      <p class="muted sec-sub">Hotely, reality, podcasty, hudobné videoklipy, reklamné zostrihy a individuálne videá.</p>
    </header>
    <div class="gallery">
      <?php foreach ($more as $n): $f = sprintf('p%02d.jpg', $n); ?>
      <a class="shot reveal" href="<?= $P . $f ?>" data-lightbox>
        <img src="<?= $P . $f ?>" alt="<?= e(t('A ďalšie projekty')) ?> – <?= e(t('ukážka')) ?> <?= $n ?>" loading="lazy">
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section why">
  <div class="wrap">
    <header class="sec-head reveal"><h2>Prečo robiť s nami</h2></header>
    <div class="why-grid">
      <div class="why-i reveal"><span class="mono">01</span><h3>Všetko od jedného tímu</h3><p>Video, dizajn, sociálne siete aj reklama na jednom mieste. Jednoduchšia komunikácia a jednotný výsledok.</p></div>
      <div class="why-i reveal"><span class="mono">02</span><h3>Na mieru, nie podľa šablóny</h3><p>Každý projekt riešime pre konkrétnu značku a konkrétny cieľ.</p></div>
      <div class="why-i reveal"><span class="mono">03</span><h3>Od športu po koncerty</h3><p>Natáčame veľké eventy aj každodenný obsah. Vieme robiť v tempe, ktoré si živé podujatie žiada.</p></div>
      <div class="why-i reveal"><span class="mono">04</span><h3>Partner, nie dodávateľ</h3><p>Sme súčasť tvojho tímu a dohodnuté termíny dodržiavame.</p></div>
    </div>
  </div>
</section>

<section class="section" id="formy" style="padding-top:0">
  <div class="wrap">
    <header class="sec-head reveal"><h2>Ako môžeme pracovať</h2></header>
    <div class="plans">
      <article class="plan reveal">
        <span class="mono">01</span>
        <h3>Jednorazový projekt</h3>
        <p>Spot, reels, logo, kampaň alebo event. Jasný rozsah, jasný termín, jasná cena.</p>
        <a class="btn btn-ghost" href="<?= BASE ?>/kontakt">Chcem ponuku</a>
      </article>
      <article class="plan feat reveal">
        <span class="tag">Najčastejšia voľba</span>
        <span class="mono">02</span>
        <h3>Mesačný balíček</h3>
        <p>Pravidelný obsah, správa sociálnych sietí, reporty. Výhodnejšie a bez starostí.</p>
        <a class="btn btn-or" href="<?= BASE ?>/kontakt">Chcem ponuku</a>
      </article>
      <article class="plan reveal">
        <span class="mono">03</span>
        <h3>Dlhodobé partnerstvo</h3>
        <p>Sme tvoj kreatívny tím. Stratégia, produkcia aj reklama pod jednou strechou.</p>
        <a class="btn btn-ghost" href="<?= BASE ?>/kontakt">Chcem ponuku</a>
      </article>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/reviews-block.php'; ?>

<section class="cta">
  <div class="wrap reveal">
    <a class="cta-big" href="<?= BASE ?>/kontakt">Poďme urobiť ďalší projekt<span>.</span></a>
    <p class="lead">Napíš alebo zavolaj, nezáväzne sa porozprávame o tvojom zadaní.</p>
    <div class="cta-row">
      <a class="btn btn-or" href="<?= BASE ?>/kontakt">Pošli nám zadanie</a>
      <a class="btn btn-ghost" href="<?= tel(PHONE_1) ?>"><?= PHONE_1 ?></a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
