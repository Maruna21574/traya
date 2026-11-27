<?php
// Google recenzie – dopíšte reálne údaje z Google profilu (nič sa nevymýšľa).
// Kým je pole 'items' prázdne, sekcia sa na webe nezobrazí.
$GOOGLE = [
  'url'    => '',      // odkaz na Google profil / recenzie, napr. https://g.page/r/.../review
  'rating' => null,    // celkové hodnotenie, napr. 5.0
  'count'  => null,    // počet recenzií, napr. 12
  'items'  => [
    // ['name' => 'Meno Priezvisko', 'stars' => 5, 'date' => 'pred mesiacom', 'text' => 'Text recenzie…'],
  ],
];
