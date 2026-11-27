<?php
require_once __DIR__ . '/config.php';
$page  = $page  ?? 'home';
$title = $title ?? 'TRA-YA | Video, dizajn a sociálne siete';
$desc  = $desc  ?? 'TRA-YA je kreatívne štúdio: videoprodukcia, grafický dizajn, správa sociálnych sietí, online marketing a podcastové štúdio.';
$nav = ['home'=>['/','Domov'],'about'=>['/o-nas','O nás'],'services'=>['/sluzby','Služby'],'collab'=>['/spolupraca','Spolupráca'],'contact'=>['/kontakt','Kontakt']];
$slug = $nav[$page][0];
$canonical = SITE_URL . lang_path($slug, LANG);
$altSk = SITE_URL . lang_path($slug, 'sk');
$altEn = SITE_URL . lang_path($slug, 'en');
if (LANG === 'en') ob_start('i18n_filter');
?><!DOCTYPE html>
<html lang="sk">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#070707">
<link rel="canonical" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="sk" href="<?= e($altSk) ?>">
<link rel="alternate" hreflang="en" href="<?= e($altEn) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($altSk) ?>">
<link rel="icon" type="image/png" href="<?= BASE ?>/assets/img/favicon.png">
<meta property="og:type" content="website">
<meta property="og:locale" content="<?= LANG === 'en' ? 'en_US' : 'sk_SK' ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= SITE_URL ?>/assets/img/logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600..800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE ?>/assets/css/main.css?v=42">
<script type="application/ld+json">
<?= json_encode([
  '@context'=>'https://schema.org','@type'=>'LocalBusiness','name'=>'TRA-YA','url'=>SITE_URL,
  'image'=>SITE_URL.'/assets/img/logo.png','telephone'=>PHONE_1,'email'=>SITE_EMAIL,
  'sameAs'=>[SOCIAL_IG,SOCIAL_FB,SOCIAL_YT],
  'description'=>t('Kreatívne štúdio: videoprodukcia, grafický dizajn, sociálne siete, online marketing.')
], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>
</script>
</head>
<body class="page-<?= e($page) ?>">
<a class="skip" href="#main">Preskočiť na obsah</a>
<header class="site-header" id="top">
  <div class="bar">
    <a class="brand" href="<?= BASE ?>/" aria-label="TRA-YA – domov"><img src="<?= BASE ?>/assets/img/logo.png" width="700" height="350" alt="TRA-YA"></a>
    <button class="burger" aria-label="Menu" aria-expanded="false" aria-controls="nav"><span></span><span></span></button>
    <nav id="nav" class="nav" aria-label="Hlavné menu">
      <?php $PIMG = BASE . '/assets/img/projects/'; ?>
      <ul class="menu">
        <?php foreach ($nav as $k => [$href, $label]): $isSub = in_array($k, ['services', 'collab'], true); ?>
        <li<?= $isSub ? ' class="has-sub"' : '' ?>>
          <a href="<?= BASE . $href ?>"<?= $k === $page ? ' class="active" aria-current="page"' : '' ?><?= $isSub ? ' aria-haspopup="true"' : '' ?>><?= $label ?><?= $isSub ? '<span class="caret" aria-hidden="true"></span>' : '' ?></a>
          <?php if ($k === 'services'): ?>
          <div class="sub mega">
            <ul>
              <?php foreach ($SERVICES as $i => $s): ?>
              <li><a class="sm-item" href="<?= BASE ?>/sluzby#<?= $s['id'] ?>"><i><?= sprintf('%02d', $i + 1) ?></i><b><?= e($s['title']) ?></b><span><?= e($s['lead']) ?></span></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php elseif ($k === 'collab'): ?>
          <div class="sub">
            <a href="<?= BASE ?>/spolupraca#klienti">Klienti</a>
            <a href="<?= BASE ?>/spolupraca#projekty">Projekty</a>
            <a href="<?= BASE ?>/spolupraca#formy">Formy spolupráce</a>
          </div>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php $skHref = (LANG === 'en' ? '§§' : BASE) . $slug; $enHref = BASE . lang_path($slug, 'en'); ?>
      <div class="lang" role="group" aria-label="Language">
        <a href="<?= $skHref ?>" hreflang="sk" lang="sk"<?= LANG === 'sk' ? ' class="on" aria-current="true"' : '' ?>>SK</a>
        <i aria-hidden="true"></i>
        <a href="<?= $enHref ?>" hreflang="en" lang="en"<?= LANG === 'en' ? ' class="on" aria-current="true"' : '' ?>>EN</a>
      </div>
      <a class="btn btn-sm nav-cta" href="<?= tel(PHONE_1) ?>">Zavolaj</a>
    </nav>
  </div>
</header>
<main id="main">
