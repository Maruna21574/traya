<?php
session_start();
require_once __DIR__ . '/includes/config.php';

$errors = []; $old = ['name'=>'','email'=>'','phone'=>'','message'=>''];
$topicsAll = [];
foreach ($SERVICES as $s) { if (empty($s['soon'])) $topicsAll[$s['id']] = $s['title']; }
$topics = [];
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) $old[$k] = trim((string)($_POST[$k] ?? ''));
    $topics = array_values(array_intersect(array_keys($topicsAll), (array)($_POST['topics'] ?? [])));
    $okToken = hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''));
    $spam = ($_POST['website'] ?? '') !== '';           // honeypot
    $tooFast = time() - (int)($_SESSION['last_send'] ?? 0) < 30;

    if (!$okToken) $errors[] = 'Platnosť formulára vypršala, skús to znova.';
    if ($tooFast) $errors[] = 'Počkaj chvíľu pred ďalším odoslaním.';
    if (mb_strlen($old['name']) < 2) $errors[] = 'Zadaj meno.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Zadaj platný e-mail.';
    if (mb_strlen($old['message']) < 10) $errors[] = 'Napíš aspoň pár slov o tom, čo potrebuješ.';
    if (empty($_POST['gdpr'])) $errors[] = 'Súhlas so spracovaním údajov je potrebný.';

    if ($spam) { header('Location: ' . BASE . lang_path('/kontakt', LANG) . '?sent=1'); exit; }
    if (!$errors) {
        $clean = fn($s) => str_replace(["\r", "\n"], ' ', $s);
        $interest = $topics ? implode(', ', array_map(fn($t) => $topicsAll[$t], $topics)) : '-';
        $body = "Meno: {$clean($old['name'])}\nE-mail: {$clean($old['email'])}\nTelefón: {$clean($old['phone'])}\nZáujem o: {$interest}\n\nSpráva:\n{$old['message']}\n";
        $headers = "From: TRA-YA web <no-reply@tra-ya.sk>\r\nReply-To: " . $clean($old['email']) . "\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        $sent = @mail(SITE_EMAIL, '=?UTF-8?B?' . base64_encode('Nový dopyt z webu TRA-YA') . '?=', $body, $headers);
        if ($sent) {
            $_SESSION['last_send'] = time();
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
            header('Location: ' . BASE . lang_path('/kontakt', LANG) . '?sent=1'); exit;
        }
        $errors[] = 'Správu sa nepodarilo odoslať. Zavolaj nám prosím alebo napíš e-mail.';
    }
}

$page = 'contact';
$title = 'Kontakt | TRA-YA';
$desc = 'Kontaktuj TRA-YA: telefón ' . PHONE_1 . ', e-mail alebo formulár. Odpovedáme do 24 hodín.';
require __DIR__ . '/includes/header.php';
$P = BASE . '/assets/img/projects/';
$sent = isset($_GET['sent']);
?>
<section class="coll-hero contact-hero" style="--bg:url('<?= $P ?>h4.jpg')">
  <div class="wrap">
    <p class="eyebrow">Kontakt</p>
    <h1>Poďme urobiť niečo <span class="hl">výnimočné.</span></h1>
    <p class="lead">Povedz nám o svojom projekte. Zavolaj, napíš alebo vyplň formulár. Odpovedáme do 24 hodín.</p>
  </div>
</section>

<section class="section contact-sec">
  <div class="wrap contact-grid">
    <div class="contact-side reveal">
      <div class="cc-list">
        <a class="cc" href="<?= tel(PHONE_1) ?>">
          <span class="cc-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.6a1 1 0 0 1-.25 1z"/></svg></span>
          <span class="cc-t"><small>Zavolaj nám</small><b><?= PHONE_1 ?></b></span><i aria-hidden="true">↗</i>
        </a>
        <a class="cc" href="<?= tel(PHONE_2) ?>">
          <span class="cc-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.6a1 1 0 0 1-.25 1z"/></svg></span>
          <span class="cc-t"><small>Alebo na druhé číslo</small><b><?= PHONE_2 ?></b></span><i aria-hidden="true">↗</i>
        </a>
        <a class="cc" href="mailto:<?= SITE_EMAIL ?>">
          <span class="cc-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm9 7.2L4.6 7 4 8l8 5.5L20 8l-.6-1z"/></svg></span>
          <span class="cc-t"><small>Napíš nám</small><b><?= SITE_EMAIL ?></b></span><i aria-hidden="true">↗</i>
        </a>
      </div>

      <div class="next">
        <h3>Čo sa stane potom</h3>
        <ol>
          <li><b>Pošleš nám správu.</b><span>Stačí pár viet o tom, čo potrebuješ.</span></li>
          <li><b>Ozveme sa ti.</b><span>Prejdeme detaily a ciele projektu.</span></li>
          <li><b>Pripravíme ponuku na mieru.</b><span>Jasný rozsah, termín aj cena.</span></li>
        </ol>
      </div>

      <div class="social">
        <a href="<?= SOCIAL_IG ?>" target="_blank" rel="noopener">Instagram</a>
        <a href="<?= SOCIAL_FB ?>" target="_blank" rel="noopener">Facebook</a>
        <a href="<?= SOCIAL_YT ?>" target="_blank" rel="noopener">YouTube</a>
      </div>
    </div>

    <div class="form-card reveal" id="formular">
      <?php if ($sent): ?>
      <div class="sent" role="status">
        <span class="sent-ico" aria-hidden="true">✓</span>
        <h2>Vďaka! Máme to.</h2>
        <p>Správu sme dostali a čoskoro sa ti ozveme.</p>
        <a class="btn btn-ghost" href="<?= BASE ?>/">Späť na domov</a>
      </div>
      <?php else: ?>
      <h2 class="form-title">Napíš nám o projekte</h2>
      <p class="form-sub">Polia označené * sú povinné.</p>
      <form class="cform" method="post" action="<?= BASE ?>/kontakt#formular" novalidate>
        <?php if ($errors): ?>
          <div class="alert err" role="alert"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <div class="hp" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

        <fieldset class="topics">
          <legend>Čo potrebuješ?</legend>
          <div class="chips-sel">
            <?php foreach ($topicsAll as $id => $label): ?>
            <label class="chip-sel"><input type="checkbox" name="topics[]" value="<?= e($id) ?>"<?= in_array($id, $topics, true) ? ' checked' : '' ?>><span><?= e($label) ?></span></label>
            <?php endforeach; ?>
          </div>
        </fieldset>

        <div class="fld"><input type="text" id="f-name" name="name" required autocomplete="name" placeholder=" " value="<?= e($old['name']) ?>"><label for="f-name">Meno *</label></div>
        <div class="row2">
          <div class="fld"><input type="email" id="f-mail" name="email" required autocomplete="email" placeholder=" " value="<?= e($old['email']) ?>"><label for="f-mail">E-mail *</label></div>
          <div class="fld"><input type="tel" id="f-tel" name="phone" autocomplete="tel" placeholder=" " value="<?= e($old['phone']) ?>"><label for="f-tel">Telefón</label></div>
        </div>
        <div class="fld"><textarea id="f-msg" name="message" rows="5" required placeholder=" "><?= e($old['message']) ?></textarea><label for="f-msg">Povedz nám o projekte *</label></div>

        <label class="check"><input type="checkbox" name="gdpr" value="1"> <span>Súhlasím so spracovaním osobných údajov na účel vybavenia dopytu.</span></label>
        <button class="btn btn-or btn-lg" type="submit">Odoslať správu <span aria-hidden="true">→</span></button>
      </form>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
