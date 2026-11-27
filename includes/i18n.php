<?php
/**
 * Jazyky: slovenčina (predvolená) a angličtina (/en/...).
 * Stránky sú napísané po slovensky. V angličtine sa výsledné HTML preloží
 * podľa slovníka nižšie (presná zhoda textu uzla alebo atribútu).
 * Nový text = pridať riadok 'slovenský text' => 'English text'.
 */
define('LANG', (($_GET['lang'] ?? '') === 'en') ? 'en' : 'sk');

// slug (SK) => slug (EN)
const SLUGS = ['/o-nas' => '/about', '/sluzby' => '/services', '/spolupraca' => '/partners', '/kontakt' => '/contact'];

function t(string $sk): string {
    if (LANG !== 'en') return $sk;
    $d = i18n_dict();
    return $d[$sk] ?? $sk;
}

/** URL aktuálnej stránky v danom jazyku (bez BASE). */
function lang_path(string $slug, string $lang): string {
    if ($lang === 'en') return $slug === '/' ? '/en/' : '/en' . (SLUGS[$slug] ?? $slug);
    return $slug;
}

function i18n_dict(): array {
    static $d = null;
    if ($d !== null) return $d;
    $n = "\u{00A0}";
    return $d = [
    // --- navigácia a spoločné ---
    'Domov' => 'Home', 'O nás' => 'About', 'Služby' => 'Services', 'Spolupráca' => 'Partners', 'Kontakt' => 'Contact',
    'Zavolaj' => 'Call us', 'Preskočiť na obsah' => 'Skip to content', 'TRA-YA – domov' => 'TRA-YA – home',
    'Hlavné menu' => 'Main menu', 'Menu' => 'Menu', 'Ozvi sa nám' => 'Get in touch', 'Čo ponúkame' => 'What we offer',
    'Čoskoro' => 'Coming soon',
    // --- titulky a popisy ---
    'TRA-YA | Kreatívne štúdio – video, dizajn, sociálne siete' => 'TRA-YA | Creative studio – video, design, social media',
    'TRA-YA je kreatívne štúdio: videoprodukcia, grafický dizajn, správa sociálnych sietí, online marketing a podcastové štúdio.' => 'TRA-YA is a creative studio: video production, graphic design, social media management, online marketing and a podcast studio.',
    'O nás | TRA-YA' => 'About us | TRA-YA',
    'TRA-YA je kreatívne štúdio pre videoprodukciu, grafický dizajn, marketingový obsah a správu sociálnych sietí. Poznaj náš prístup.' => 'TRA-YA is a creative studio for video production, graphic design, marketing content and social media management. Get to know our approach.',
    'Služby | TRA-YA' => 'Services | TRA-YA',
    'Videoprodukcia, sociálne siete, grafický dizajn, online marketing a podcastové štúdio. Individuálne zákazky aj mesačné balíčky.' => 'Video production, social media, graphic design, online marketing and a podcast studio. Custom projects and monthly packages.',
    'Spolupráca a referencie | TRA-YA' => 'Partners and references | TRA-YA',
    'Spolupráce, na ktoré sme hrdí: HC Slovan Bratislava, Nitra Knights, Rytmus & Košický orchester, Králi ulice a ďalší. Videoprodukcia, sociálne siete, eventy.' => 'Collaborations we are proud of: HC Slovan Bratislava, Nitra Knights, Rytmus & Košice Orchestra, Králi ulice and more. Video production, social media, events.',
    'Kontakt | TRA-YA' => 'Contact | TRA-YA',
    'Kontaktuj TRA-YA: telefón ' . PHONE_1 . ', e-mail alebo formulár. Odpovedáme do 24 hodín.' => 'Contact TRA-YA: phone ' . PHONE_1 . ', email or the form. We reply within 24 hours.',
    'Kreatívne štúdio: videoprodukcia, grafický dizajn, sociálne siete, online marketing.' => 'Creative studio: video production, graphic design, social media, online marketing.',
    // --- domov ---
    'Robíme obsah, ktorý' => 'We make content that', "sa nedá{$n}prehliadnuť." => "can't{$n}be ignored.",
    'Video, dizajn, sociálne siete a reklama na jednom mieste. Od nápadu po hotový výsledok.' => 'Video, design, social media and advertising in one place. From idea to finished result.',
    'Video' => 'Video', 'Dizajn' => 'Design', 'Sociálne siete' => 'Social media', 'Marketing' => 'Marketing',
    'VIDEO' => 'VIDEO', 'DIZAJN' => 'DESIGN', 'SOCIÁLNE SIETE' => 'SOCIAL MEDIA', 'MARKETING' => 'MARKETING', 'PODCAST' => 'PODCAST',
    'SOCIAL' => 'SOCIAL', 'ADS' => 'ADS',
    'Všetko, čo tvoja značka potrebuje' => 'Everything your brand needs', 'Detail všetkých služieb' => 'All services in detail',
    'Spolupráce, na ktoré sme hrdí' => 'Collaborations we are proud of', 'Robili sme pre' => 'We have worked for',
    'Slížovica (Horkýže Slíže)' => 'Slížovica (Horkýže Slíže)', 'Rytmus & Košický orchester' => 'Rytmus & Košice Orchestra',
    'a ďalší…' => 'and more…', 'Pozri naše projekty' => 'See our projects',
    'Ako pracujeme' => 'How we work', 'Jednoducho, rýchlo, na mieru' => 'Simple, fast, tailor-made',
    'Rozhovor.' => 'Conversation.', 'Povieš nám, čo potrebuješ a aký máš cieľ.' => 'You tell us what you need and what your goal is.',
    'Návrh.' => 'Proposal.', 'Pripravíme koncept a jasnú ponuku.' => 'We prepare a concept and a clear offer.',
    'Tvorba.' => 'Production.', 'Natáčame, strihame, navrhujeme.' => 'We shoot, edit and design.',
    'Výsledok.' => 'Result.', 'Odovzdáme hotový obsah a pomôžeme ho nasadiť.' => 'We deliver the finished content and help you launch it.',
    'Poďme spolu niečo vytvoriť' => "Let's create something together",
    'Individuálne zákazky aj mesačné balíčky. Napíš alebo zavolaj, nezáväzne sa porozprávame.' => 'Custom projects and monthly packages. Write or call us, no strings attached.',
    'Napísať správu' => 'Write a message',
    'Naša práca' => 'Our work', 'Dôverovali nám' => 'Trusted by', 'Výber z našich projektov' => 'A selection of our projects', 'Pozri všetky projekty' => 'See all projects',
    'Eventy' => 'Events', 'Hudba' => 'Music', 'Šport' => 'Sport', 'Videoklipy' => 'Music videos',
    'Prepnúť tému' => 'Toggle theme', 'Kreatívne štúdio' => 'Creative studio', 'Kreatívne' => 'Creative', 'štúdio' => 'studio',
    'Chceš vedieť viac' => 'Want to know more', 'Nevieš, čo potrebuješ' => 'Not sure what you need', 'Pošli nám zadanie' => 'Send us a brief',
    'Koncerty a festivaly' => 'Concerts and festivals', 'Hudobné videoklipy' => 'Music videos', 'Reklamný spot' => 'Commercial',
    'Promo video' => 'Promo video', 'Reklama' => 'Advertising', 'Prosto House' => 'Prosto House',
    'Video, dizajn a marketing,' => 'Video, design and marketing', 'ktoré spolu fungujú.' => 'that work together.',
    'Robíme obsah,' => 'We make content', 'ktorý' => 'that',
    'Projekty' => 'Projects',
    'Máš projekt?' => 'Got a project?', 'Sledujte nás' => 'Follow us', 'Späť hore' => 'Back to top',
    'Naša práca hovorí' => 'Our work speaks',
    'za nás.' => 'for us.',
    'Hokej, americký futbal, festivaly, koncerty aj mesačná správa sociálnych sietí. Pozri, čo sme urobili pre ostatných. Spravíme to aj pre teba.' => 'Hockey, American football, festivals, concerts and monthly social media management. See what we have done for others. We will do it for you too.',
    'Pozri projekty' => 'See projects',
    'Vybrané projekty' => 'Selected projects',
    'Oficiálna videoprodukcia pre tím amerického futbalu.' => 'Official video production for an American football team.',
    'Športové videá a promo obsah.' => 'Sports videos and promo content.',
    'Špeciálny koncertný projekt.' => 'Special concert project.',
    'Video z galavečera bojových športov.' => 'Video from a combat sports gala evening.',
    'Nakrúcanie festivalu.' => 'Festival filming.',
    'Športový obsah' => 'Sports content',
    'Promo videá' => 'Promo videos',
    'Aftermovie' => 'Aftermovie',
    'Festival' => 'Festival',
    'Chcem niečo podobné' => 'I want something similar',
    'Správa sociálnych sietí, ktorá drží značku v hre.' => 'Social media management that keeps your brand in the game.',
    'Chcem pravidelný obsah' => 'I want regular content',
    'Prečo robiť s nami' => 'Why work with us',
    'Všetko od jedného tímu' => 'Everything from one team',
    'Video, dizajn, sociálne siete aj reklama na jednom mieste. Jednoduchšia komunikácia a jednotný výsledok.' => 'Video, design, social media and advertising in one place. Simpler communication and a consistent result.',
    'Na mieru, nie podľa šablóny' => 'Tailor-made, not template-based',
    'Každý projekt riešime pre konkrétnu značku a konkrétny cieľ.' => 'We approach every project for a specific brand and a specific goal.',
    'Od športu po koncerty' => 'From sport to concerts',
    'Natáčame veľké eventy aj každodenný obsah. Vieme robiť v tempe, ktoré si živé podujatie žiada.' => 'We film big events and everyday content. We can work at the pace a live event demands.',
    'Partner, nie dodávateľ' => 'A partner, not a supplier',
    'Sme súčasť tvojho tímu a dohodnuté termíny dodržiavame.' => 'We are part of your team and we keep agreed deadlines.',
    'Poďme urobiť ďalší projekt' => 'Let\'s do the next project',
    'Napíš alebo zavolaj, nezáväzne sa porozprávame o tvojom zadaní.' => 'Write or call us, we can talk through your brief with no strings attached.',
    'Poďme urobiť niečo' => 'Let\'s do something',
    'výnimočné.' => 'exceptional.',
    'Povedz nám o svojom projekte. Zavolaj, napíš alebo vyplň formulár. Odpovedáme do 24 hodín.' => 'Tell us about your project. Call, write or fill in the form. We reply within 24 hours.',
    'Zavolaj nám' => 'Call us',
    'Alebo na druhé číslo' => 'Or the second number',
    'Napíš nám' => 'Write to us',
    'Čo sa stane potom' => 'What happens next',
    'Pošleš nám správu.' => 'You send us a message.',
    'Stačí pár viet o tom, čo potrebuješ.' => 'A few sentences about what you need is enough.',
    'Ozveme sa ti.' => 'We get back to you.',
    'Prejdeme detaily a ciele projektu.' => 'We go through the details and goals of the project.',
    'Pripravíme ponuku na mieru.' => 'We prepare a tailored offer.',
    'Jasný rozsah, termín aj cena.' => 'Clear scope, deadline and price.',
    'Vďaka! Máme to.' => 'Thank you! We got it.',
    'Správu sme dostali a čoskoro sa ti ozveme.' => 'We received your message and will get back to you soon.',
    'Späť na domov' => 'Back to home',
    'Napíš nám o projekte' => 'Tell us about your project',
    'Polia označené * sú povinné.' => 'Fields marked * are required.',
    'Čo potrebuješ?' => 'What do you need?',
    'Povedz nám o projekte *' => 'Tell us about your project *',
    'Odoslať správu' => 'Send message',
    'Pozri našu prácu' => 'See our work',
    'Nepredávame šablóny.' => 'We do not sell templates.',
    'Vymýšľame riešenia.' => 'We design solutions.',
    'Tvoríme videá, vizuály a obsah pre sociálne siete. Staráme sa o profily, plánujeme obsah a pomáhame s online reklamou.' => 'We create videos, visuals and social media content. We manage profiles, plan content and help with online advertising.',
    'Všetko dostaneš od jedného tímu, takže komunikácia je jednoduchá a výsledok jednotný. Každý projekt je na mieru, pre konkrétnu značku a konkrétny cieľ.' => 'You get everything from one team, so communication is simple and the result is consistent. Every project is tailor-made, for a specific brand and a specific goal.',
    'Všetky služby' => 'All services',
    'Oblasti' => 'Fields',
    'Koncerty' => 'Concerts',
    'Festivaly' => 'Festivals',
    'Hotely' => 'Hotels',
    'Reality' => 'Real estate',
    'Podcasty' => 'Podcasts',
    // --- recenzie ---
    'Recenzie' => 'Reviews', 'Čo o nás hovoria klienti' => 'What our clients say', 'recenzií na Google' => 'reviews on Google',
    'Všetky recenzie na Google' => 'All reviews on Google', 'z 5 hviezdičiek' => 'out of 5 stars',
    // --- o nás ---
    'Kreatívci, ktorí to' => 'Creatives who', 'myslia vážne.' => 'take it seriously.',
    'Sme štúdio pre značky, firmy aj jednotlivcov. Spájame video, dizajn a marketing tak, aby spolu fungovali.' => 'We are a studio for brands, companies and individuals. We combine video, design and marketing so they work together.',
    'Čo robíme' => 'What we do',
    'Tvoríme videá, vizuály a obsah pre sociálne siete. Staráme sa o profily, plánujeme obsah a pomáhame s online reklamou. Všetko dostaneš od jedného tímu, takže komunikácia je jednoduchá a výsledok jednotný.' => 'We create videos, visuals and social media content. We manage profiles, plan content and help with online advertising. You get everything from one team, so communication is simple and the result is consistent.',
    'Každý projekt je na mieru. Nepredávame šablóny, ale vymýšľame riešenie pre konkrétnu značku a konkrétny cieľ.' => 'Every project is tailor-made. We do not sell templates, we design a solution for a specific brand and a specific goal.',
    'Na čom si zakladáme' => 'What we stand for',
    'Silná vizuálna komunikácia' => 'Strong visual communication', 'Obsah, ktorý zaujme a prinesie výsledky.' => 'Content that grabs attention and brings results.',
    'Partnerský prístup' => 'Partnership approach', 'Nie sme dodávateľ, ale súčasť tvojho tímu.' => 'We are not a supplier, we are part of your team.',
    'Rýchlosť a spoľahlivosť' => 'Speed and reliability', 'Dohodnuté termíny dodržiavame.' => 'We keep the agreed deadlines.',
    'Chceš vedieť viac?' => 'Want to know more?', 'Kontaktuj nás' => 'Contact us', 'Pozri služby' => 'See services',
    // --- služby ---
    "Čo pre teba" => 'What we can', 'vieme urobiť.' => 'do for you.',
    'Individuálne zákazky aj mesačné balíčky. Povedz nám, čo potrebuješ.' => 'Custom projects and monthly packages. Tell us what you need.',
    'Nevieš, čo potrebuješ?' => "Not sure what you need?", 'Ozvi sa a spoločne vyberieme to najlepšie.' => "Get in touch and we'll choose the best option together.",
    // položky zo zoznamu služieb (config)
    'Videoprodukcia' => 'Video production', 'Od nápadu po finálny strih.' => 'From idea to final cut.',
    'Reklamné spoty a brand videá' => 'Commercials and brand videos', 'Reels a shorts' => 'Reels and shorts',
    'Rozhovory a podcasty' => 'Interviews and podcasts', 'Aftermovie z eventov' => 'Event aftermovies',
    'Produktové a promo videá' => 'Product and promo videos', 'Strih a postprodukcia' => 'Editing and post-production',
    'Profily, ktoré žijú a rastú.' => 'Profiles that live and grow.', 'Správa Instagram, Facebook, LinkedIn' => 'Instagram, Facebook and LinkedIn management',
    'Content plán' => 'Content plan', 'Tvorba kreatívy' => 'Creative production', 'Publikovanie' => 'Publishing', 'Mesačné reporty' => 'Monthly reports',
    'Grafický dizajn' => 'Graphic design', 'Vizuál, ktorý sa zapamätá.' => 'Visuals people remember.',
    'Brand identity a logo' => 'Brand identity and logo', 'Vizuály pre sociálne siete' => 'Social media visuals',
    'Letáky, bannery, katalógy' => 'Flyers, banners, catalogues', 'Tlačoviny' => 'Print materials', 'Ilustrácie a vektor' => 'Illustration and vector art',
    'Online marketing' => 'Online marketing', 'Reklama, ktorá prináša výsledky.' => 'Advertising that delivers results.',
    'Meta Ads' => 'Meta Ads', 'Google Ads' => 'Google Ads', 'Remarketing' => 'Remarketing', 'Newsletter' => 'Newsletter',
    'Podcastové štúdio' => 'Podcast studio', 'Nahrávaj u nás alebo u seba.' => 'Record with us or at your place.',
    '2 až 4 hostia' => '2 to 4 guests', 'Profesionálne nasvietenie' => 'Professional lighting', 'Natáčanie mimo štúdia' => 'Off-site recording',
    '3D videá' => '3D videos', 'Pripravujeme pre vás.' => 'Coming soon.', '3D animácie produktov' => '3D product animations',
    'Logo animácie' => 'Logo animations', 'Motion grafika' => 'Motion graphics',
    // --- spolupráca ---
    'Spolupráce,' => 'Collaborations', 'na ktoré sme hrdí.' => 'we are proud of.',
    'Správa sociálnych sietí, veľké eventy aj videoprodukcia. Pozri, s kým sme už robili.' => 'Social media management, big events and video production. See who we have worked with.',
    'Klienti' => 'Clients', 'Pre koho tvoríme' => 'Who we create for',
    'Horkýže Slíže' => 'Horkýže Slíže', 'Hokej' => 'Ice hockey', 'Koncert' => 'Concert', 'Bojové športy' => 'Combat sports', 'Americký futbal' => 'American football',
    'Nakrúcanie festivalu' => 'Festival filming', 'Športové videá a promo obsah' => 'Sports videos and promo content',
    'Špeciálny koncertný projekt' => 'Special concert project', 'Galavečer' => 'Gala evening', 'Oficiálna videoprodukcia tímu' => 'Official team video production',
    'Správa sociálnych sietí' => 'Social media management',
    'Pre viacerých klientov zabezpečujeme mesačný obsah, dlhodobý rast a konzistentnú komunikáciu značky.' => 'For several clients we provide monthly content, long-term growth and consistent brand communication.',
    'Oficiálna videoprodukcia pre tím amerického futbalu.' => 'Official video production for an American football team.',
    'Veľké podujatia a známe značky' => 'Big events and well-known brands', 'Festivaly, šport, koncerty a galavečery.' => 'Festivals, sport, concerts and gala evenings.',
    'A ďalšie projekty' => 'And other projects', 'Hotely, reality, podcasty, hudobné videoklipy, reklamné zostrihy a individuálne videá.' => 'Hotels, real estate, podcasts, music videos, ad cuts and custom videos.',
    'ukážka' => 'preview', 'Zavrieť' => 'Close',
    'Formy spolupráce' => 'Ways of working together', 'Ako môžeme pracovať' => 'How we can work together',
    'Jednorazový projekt' => 'One-off project', 'Spot, reels, logo, kampaň alebo event. Jasný rozsah, jasný termín, jasná cena.' => 'A spot, reels, logo, campaign or event. Clear scope, clear deadline, clear price.',
    'Mesačný balíček' => 'Monthly package', 'Pravidelný obsah, správa sociálnych sietí, reporty. Výhodnejšie a bez starostí.' => 'Regular content, social media management, reports. Better value and no worries.',
    'Najčastejšia voľba' => 'Most popular',
    'Dlhodobé partnerstvo' => 'Long-term partnership', 'Sme tvoj kreatívny tím. Stratégia, produkcia aj reklama pod jednou strechou.' => 'We are your creative team. Strategy, production and advertising under one roof.',
    'Pošli nám zadanie' => 'Send us a brief', 'Odpovieme do 24 hodín.' => 'We reply within 24 hours.', 'Chcem ponuku' => 'I want an offer',
    // --- kontakt ---
    'Ozvi sa' => 'Get in', 'nám.' => 'touch.',
    'Zavolaj, napíš alebo vyplň formulár. Odpovedáme do 24 hodín.' => 'Call, write or fill in the form. We reply within 24 hours.',
    'Telefón' => 'Phone', 'E-mail' => 'Email', 'Meno *' => 'Name *', 'E-mail *' => 'Email *', 'Správa *' => 'Message *',
    'Súhlasím so spracovaním osobných údajov na účel vybavenia dopytu.' => 'I agree to the processing of my personal data for the purpose of handling my enquiry.',
    'Odoslať správu' => 'Send message', 'Web' => 'Web',
    'Vďaka! Správu sme dostali a čoskoro sa ozveme.' => 'Thank you! We received your message and will get back to you soon.',
    'Platnosť formulára vypršala, skús to znova.' => 'The form has expired, please try again.',
    'Počkaj chvíľu pred ďalším odoslaním.' => 'Please wait a moment before sending again.',
    'Zadaj meno.' => 'Please enter your name.', 'Zadaj platný e-mail.' => 'Please enter a valid email.',
    'Napíš aspoň pár slov o tom, čo potrebuješ.' => 'Please write a few words about what you need.',
    'Súhlas so spracovaním údajov je potrebný.' => 'Consent to data processing is required.',
    'Správu sa nepodarilo odoslať. Zavolaj nám prosím alebo napíš e-mail.' => 'The message could not be sent. Please call us or send an email.',
    // --- footer ---
    'Kreatívne štúdio pre značky, firmy a jednotlivcov.' => 'Creative studio for brands, companies and individuals.',
    'Všetky práva vyhradené.' => 'All rights reserved.', 'Späť hore ↑' => 'Back to top ↑',
    ];
}

/** Výstupný filter: preloží text a atribúty, prepíše odkazy na /en/... */
function i18n_filter(string $html): string {
    $d = i18n_dict();
    $dec = fn(string $s) => html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // textové uzly
    $html = preg_replace_callback('/>([^<>]+)(?=<)/u', function ($m) use ($d, $dec) {
        $raw = $m[1];
        $trim = trim($raw);
        if ($trim === '') return $m[0];
        $key = $dec($trim);
        if (!isset($d[$key])) return $m[0];
        $lead = substr($raw, 0, strlen($raw) - strlen(ltrim($raw)));
        $trail = substr($raw, strlen(rtrim($raw)));
        return '>' . $lead . htmlspecialchars($d[$key], ENT_NOQUOTES, 'UTF-8') . $trail;
    }, $html);

    // atribúty
    $html = preg_replace_callback('/\b(alt|aria-label|content|title|placeholder)="([^"]*)"/u', function ($m) use ($d, $dec) {
        $key = $dec($m[2]);
        return isset($d[$key]) ? $m[1] . '="' . htmlspecialchars($d[$key], ENT_COMPAT, 'UTF-8') . '"' : $m[0];
    }, $html);

    // odkazy na podstránky -> /en/...
    $b = BASE;
    foreach (SLUGS as $sk => $en) {
        $html = str_replace(['href="' . $b . $sk, 'action="' . $b . $sk], ['href="' . $b . '/en' . $en, 'action="' . $b . '/en' . $en], $html);
    }
    $html = str_replace('href="' . $b . '/"', 'href="' . $b . '/en/"', $html);
    // prepínač jazyka (SK odkazy sú označené, aby ich filter nepreložil)
    $html = str_replace('href="§§', 'href="' . $b, $html);
    $html = str_replace('<html lang="sk">', '<html lang="en">', $html);
    return $html;
}
