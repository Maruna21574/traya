<?php
// Základná konfigurácia webu TRA-YA
$__b = rtrim(str_replace(chr(92), '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
define('BASE', $__b === '.' ? '' : $__b);
const SITE_NAME   = 'TRA-YA';
// na testovacej doméne (*.clicki.sk) sa použije jej adresa a web sa zakáže indexovať
$__h = strtolower($_SERVER['HTTP_HOST'] ?? '');
$__test = (bool)preg_match('/(^|\.)clicki\.sk$/', $__h);
define('SITE_URL', $__test ? 'https://' . $__h : 'https://www.tra-ya.sk');
if ($__test && !headers_sent()) header('X-Robots-Tag: noindex, nofollow');
const SITE_EMAIL  = 'info@tra-ya.sk'; // sem chodia správy z kontaktného formulára
const PHONE_1     = '+421 907 300 132';
const PHONE_2     = '+421 915 611 903';
const SOCIAL_IG   = 'https://www.instagram.com/fulikos_creative_nest/';
const SOCIAL_FB   = 'https://www.facebook.com/profile.php?id=61574446918481';
const SOCIAL_YT   = 'https://www.youtube.com/@emesvideo222';

function tel(string $p): string { return 'tel:' . preg_replace('/\s+/', '', $p); }
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Obrázok ku každej službe (assets/img/projects/)
$SVC_IMG = ['video' => 'p10', 'social' => 'p01', 'dizajn' => 'p14', 'marketing' => 'p15', 'podcast' => 'p17', '3d' => 'p21'];

// Zoznam služieb (používa sa na domovskej stránke aj na stránke Služby)
$SERVICES = [
  ['id'=>'video', 'icon'=>'▶', 'title'=>'Videoprodukcia', 'lead'=>'Od nápadu po finálny strih.',
   'items'=>['Reklamné spoty a brand videá','Reels a shorts','Rozhovory a podcasty','Aftermovie z eventov','Produktové a promo videá','Strih a postprodukcia']],
  ['id'=>'social', 'icon'=>'@', 'title'=>'Sociálne siete', 'lead'=>'Profily, ktoré žijú a rastú.',
   'items'=>['Správa Instagram, Facebook, LinkedIn','Content plán','Tvorba kreatívy','Publikovanie','Mesačné reporty']],
  ['id'=>'dizajn', 'icon'=>'✦', 'title'=>'Grafický dizajn', 'lead'=>'Vizuál, ktorý sa zapamätá.',
   'items'=>['Brand identity a logo','Vizuály pre sociálne siete','Letáky, bannery, katalógy','Tlačoviny','Ilustrácie a vektor']],
  ['id'=>'marketing', 'icon'=>'↗', 'title'=>'Online marketing', 'lead'=>'Reklama, ktorá prináša výsledky.',
   'items'=>['Meta Ads','Google Ads','Remarketing','Newsletter']],
  ['id'=>'podcast', 'icon'=>'●', 'title'=>'Podcastové štúdio', 'lead'=>'Nahrávaj u nás alebo u seba.',
   'items'=>['2 až 4 hostia','Profesionálne nasvietenie','Strih a postprodukcia','Natáčanie mimo štúdia']],
  ['id'=>'3d', 'icon'=>'◆', 'title'=>'3D videá', 'lead'=>'Pripravujeme pre vás.',
   'items'=>['3D animácie produktov','Logo animácie','Motion grafika'], 'soon'=>true],
];
require_once __DIR__ . '/i18n.php';
