<?php
// /Pages/about.php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) session_start();

/* ===== i18n bootstrap =====
   Gebruikt jouw bestaande config/i18n.php mits aanwezig.
   Verwacht: t('key'), lang(), with_lang('/pad')
*/
if (file_exists(__DIR__ . '/../config/i18n.php')) {
  require_once __DIR__ . '/../config/i18n.php';
}

/* ===== Fallback mini-helpers (alleen als i18n ontbreekt) ===== */
if (!function_exists('lang')) {
  function lang(): string { return $_GET['lang'] ?? ($_SESSION['lang'] ?? 'nl'); }
}
if (!function_exists('_ft')) {
  function _ft(array $map): string {
    $l = function_exists('lang') ? lang() : 'en';
    return $map[$l] ?? ($map['en'] ?? reset($map));
  }
}
if (!function_exists('t')) {
  function t(string $key): string {
    static $cache;
    if ($cache === null) {
      $l = lang();
      $file = __DIR__ . "/../lang/{$l}.php";
      $cache = file_exists($file) ? include $file : [];
    }
    return $cache[$key] ?? $key;
  }
}
if (!function_exists('with_lang')) {
  function with_lang(string $path): string {
    $l = lang();
    $sep = (strpos($path, '?') !== false) ? '&' : '?';
    return $path . $sep . 'lang=' . urlencode($l);
  }
}

/* Page vars */
$brand = function_exists('t') ? t('brand') : 'DBDProjects';
$title = ((function_exists('t') ? t('nav_about') : 'About') . ' — ' . $brand);
$year  = date('Y');
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(lang(), ENT_QUOTES, 'UTF-8') ?>">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars(_ft([
    'nl' => 'Leer meer over '.$brand.' — ons verhaal, aanpak en waarden. Sinds 2024 bouwen wij slimme maatwerkwebsites.',
    'en' => 'Learn more about '.$brand.' — our story, approach, and values. Since 2024 we build smart bespoke websites.',
    'tr' => $brand.' hakkında daha fazlası — hikayemiz, yaklaşımımız ve değerlerimiz. 2024’ten beri akıllı özel web siteleri üretiyoruz.',
    'de' => 'Erfahre mehr über '.$brand.' — unsere Geschichte, Herangehensweise und Werte. Seit 2024 bauen wir smarte maßgeschneiderte Websites.',
    'fr' => 'En savoir plus sur '.$brand.' — notre histoire, notre approche et nos valeurs. Depuis 2024, nous créons des sites sur mesure.'
  ]), ENT_QUOTES, 'UTF-8') ?>" />

  <!-- Open Graph / Twitter -->
  <meta property="og:title" content="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:description" content="<?= htmlspecialchars(_ft([
    'nl' => 'Ons verhaal en aanpak bij '.$brand.'.',
    'en' => 'Our story and approach at '.$brand.'.',
    'tr' => $brand.'’de hikayemiz ve yaklaşımımız.',
    'de' => 'Unsere Geschichte und Herangehensweise bei '.$brand.'.',
    'fr' => 'Notre histoire et notre approche chez '.$brand.'.'
  ]), ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="/Pictures/Logo.png">
  <meta property="og:url" content="<?= htmlspecialchars(with_lang('/Pages/about.php'), ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:card" content="summary_large_image">

  <!-- Preload hero asset (optioneel) -->
  <link rel="preload" as="image" href="/Pictures/description-2.jpeg" fetchpriority="high">

  <!-- Basis styles (consistent met index.php) -->
  <style>
    :root{
      --bg:#ffffff;
      --text:#0f172a;
      --muted:#64748b;
      --border:#e5e7eb;
      --primary-300:#7dd3fc;
      --primary-500:#0ea5e9;
      --primary-600:#0284c7;
      --ring:rgba(14,165,233,.25);
      --chip:#eef2ff;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      background:var(--bg);
      color:var(--text);
      font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
      line-height:1.6;
      text-rendering:optimizeLegibility;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }
    a{color:inherit}
    a:focus-visible, .cta:focus-visible { outline:3px solid var(--primary-500); outline-offset:2px; border-radius:12px; }

    .wrap{max-width:1200px;margin:0 auto;padding:20px}
    .hero{
      padding:64px 22px 28px;
      background:linear-gradient(180deg, rgba(125,211,252,.15), rgba(2,132,199,.06));
      border-bottom:1px solid var(--border);
    }
    .hero-inner{
      max-width:1200px;margin:0 auto;
      display:grid;gap:20px;grid-template-columns:1.1fr .9fr;align-items:center
    }
    @media(max-width:900px){ .hero-inner{grid-template-columns:1fr} }
    .breadcrumbs{font-size:.95rem;color:#334155;margin-bottom:8px}
    .breadcrumbs a{color:#0f172a;text-decoration:none}
    .breadcrumbs a:hover{color:var(--primary-600)}
    h1{font-size:clamp(1.6rem,2.6vw,2.4rem); line-height:1.2; margin:0}
    .lead{color:var(--muted); margin-top:10px}

    .hero-card{
      background:#fff;border:1px solid var(--border); border-radius:16px; padding:16px;
      box-shadow:0 10px 30px rgba(2,132,199,.08);
    }
    .badge-row{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px}
    .chip{
      display:inline-flex;align-items:center;gap:8px;
      background:var(--chip); border:1px solid #e2e8f0; color:#334155;
      padding:6px 10px; border-radius:999px; font-weight:600; font-size:.9rem;
    }
    .chip svg{width:16px;height:16px}

    .section{padding:34px 22px}
    .grid-2{display:grid;gap:26px;grid-template-columns:1fr 1fr}
    @media(max-width:900px){ .grid-2{grid-template-columns:1fr} }
    .card{
      background:#fff;border:1px solid var(--border); border-radius:16px; padding:20px;
      box-shadow:0 8px 24px rgba(2,132,199,.06);
    }
    .card h2{margin:0 0 8px;font-size:1.2rem}
    .ul-check{list-style:none;padding:0;margin:0; display:grid; gap:10px}
    .ul-check li{display:flex;gap:10px;align-items:flex-start}
    .ul-check svg{width:18px;height:18px;color:var(--primary-600);margin-top:4px}

    .timeline{position:relative;padding-left:24px}
    .timeline::before{
      content:""; position:absolute; left:8px; top:0; bottom:0; width:2px;
      background:linear-gradient(var(--primary-300), var(--primary-600))
    }
    .tl-item{position:relative;margin-bottom:18px}
    .tl-dot{
      position:absolute;left:-2px;top:4px;width:12px;height:12px;border-radius:999px;
      background:#fff;border:2px solid var(--primary-600);
      box-shadow:0 0 0 4px rgba(14,165,233,.12)
    }

    .cta{
      display:inline-flex;align-items:center;gap:10px;margin-top:10px;
      padding:10px 14px;border-radius:12px;border:1px solid var(--border);background:#fff;
      text-decoration:none;color:#0f172a;font-weight:800;transition:transform .12s ease, box-shadow .2s ease, color .2s ease, border-color .2s ease;
      box-shadow:0 8px 18px rgba(2,132,199,.08);
    }
    .cta:hover{border-color:var(--primary-600); color:var(--primary-600); box-shadow:0 12px 28px rgba(2,132,199,.16); transform:translateY(-1px)}
    .cta svg{width:18px;height:18px}

    /* Respect user motion preferences */
    @media (prefers-reduced-motion: reduce) {
      * { animation-duration: 0.001ms !important; animation-iteration-count: 1 !important; transition-duration: 0.001ms !important; scroll-behavior: auto !important; }
    }
  </style>
</head>
<body>

<?php
// Navbar includen (eerst /Pages/navbar.php), anders overslaan
$navLocal = __DIR__ . '/navbar.php';
$navRoot  = dirname(__DIR__) . '/Pages/navbar.php'; // fallback pad
if (file_exists($navLocal))      { require_once $navLocal; }
elseif (file_exists($navRoot))   { require_once $navRoot; }
?>

<!-- HERO -->
<section class="hero" role="banner" aria-label="<?= htmlspecialchars(t('nav_about') ?: 'About', ENT_QUOTES, 'UTF-8') ?>">
  <div class="hero-inner">
    <div>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="<?= htmlspecialchars(with_lang('/index.php'), ENT_QUOTES, 'UTF-8') ?>"><?= function_exists('t') ? t('nav_home') : 'Home' ?></a> ›
        <span aria-current="page"><?= function_exists('t') ? t('nav_about') : 'About' ?></span>
      </nav>

      <h1><?= function_exists('t') ? t('story_title') : 'Sinds 2024 bouwen wij slimme maatwerkwebsites' ?></h1>

      <p class="lead">
        <?= function_exists('t') ? t('story_p1') : 'We zagen dat veel bedrijven duizenden euro’s betalen voor maatwerk websites. Dat kan slimmer en efficiënter.' ?>
        <br>
        <?= function_exists('t') ? t('story_p2') : 'Met ons eigen systeem en AI-kennis leveren we betaalbare oplossingen op maat — zonder in te leveren op kwaliteit.' ?>
      </p>

      <div class="badge-row" role="list" aria-label="Highlights">
        <span class="chip" role="listitem" title="<?= htmlspecialchars(t('story_since'), ENT_QUOTES, 'UTF-8') ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M8 2v4M16 2v4M3 10h18M5 22h14a2 2 0 0 0 2-2V8H3v12a2 2 0 0 0 2 2Z"/></svg>
          <?= function_exists('t') ? t('story_since') : 'Actief sinds 2024' ?>
        </span>
        <span class="chip" role="listitem" title="<?= htmlspecialchars(t('story_model'), ENT_QUOTES, 'UTF-8') ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2v20M2 12h20"/></svg>
          <?= function_exists('t') ? t('story_model') : 'Maatwerk + eigen systeem' ?>
        </span>
        <span class="chip" role="listitem" title="<?= htmlspecialchars(t('story_ai'), ENT_QUOTES, 'UTF-8') ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15A7.5 7.5 0 0 0 21 12a7.5 7.5 0 0 0-1.6-3M4.6 9A7.5 7.5 0 0 0 3 12a7.5 7.5 0 0 0 1.6 3"/></svg>
          <?= function_exists('t') ? t('story_ai') : 'AI-ondersteund' ?>
        </span>
      </div>

      <a class="cta" href="<?= htmlspecialchars(with_lang('/Pages/prices.php'), ENT_QUOTES, 'UTF-8') ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m7 7 10 10M17 7v10H7"/></svg>
        <?= function_exists('t') ? t('cta_story') : 'Ontdek prijzen' ?>
      </a>
    </div>

    <div class="hero-card" aria-label="Capabilities">
      <div class="badge-row">
        <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M8 21h8M12 17v4"/><rect x="3" y="3" width="18" height="14" rx="2"/></svg><?= t('chip_appointments') ?></span>
        <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 12h18M3 6h18M3 18h18"/></svg><?= t('chip_seo') ?></span>
        <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 3v7h7"/><path d="M21 21v-7h-7"/></svg><?= t('chip_automation') ?></span>
        <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 3h18v14H3z"/><path d="M9 21h6"/></svg><?= t('chip_analytics') ?></span>
        <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20 7l-8 8-4-4"/></svg><?= t('chip_integrations') ?></span>
        <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 7h18M6 3v4M18 3v4"/><rect x="3" y="7" width="18" height="14" rx="2"/></svg><?= t('chip_maintenance') ?></span>
      </div>
    </div>
  </div>
</section>

<!-- OVER ONS / WAAROM WIJ -->
<section class="section">
  <div class="wrap grid-2">
    <div class="card">
      <h2><?= _ft(['nl'=>'Onze aanpak','en'=>'Our approach','tr'=>'Yaklaşımımız','de'=>'Unser Ansatz','fr'=>'Notre approche']) ?></h2>
      <p><?= _ft([
        'nl' => 'We combineren design, development en automatisering. Elk project start met een korte inventarisatie, waarna we snel een klikbaar ontwerp tonen. Vervolgens bouwen we modulair en schaalbaar door.',
        'en' => 'We combine design, development, and automation. Each project starts with a short discovery, then we quickly present a clickable design and build modular and scalable.',
        'tr' => 'Tasarım, geliştirme ve otomasyonu birleştiriyoruz. Her proje kısa bir keşif ile başlar; ardından tıklanabilir bir tasarım sunar ve modüler, ölçeklenebilir şekilde ilerleriz.',
        'de' => 'Wir kombinieren Design, Entwicklung und Automatisierung. Jedes Projekt beginnt mit einer kurzen Analyse, gefolgt von einem klickbaren Entwurf. Danach bauen wir modular und skalierbar aus.',
        'fr' => 'Nous combinons design, développement et automatisation. Chaque projet commence par une brève découverte, puis nous présentons rapidement une maquette cliquable et construisons de manière modulaire et évolutive.'
      ]) ?></p>
      <ul class="ul-check">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <div><strong>UX-first</strong><br><?= _ft([
            'nl'=>'Wireframes & testbare flows voor we bouwen.',
            'en'=>'Wireframes and testable flows before we build.',
            'tr'=>'Geliştirmeden önce wireframe ve test edilebilir akışlar.',
            'de'=>'Wireframes & testbare Flows bevor wir bauen.',
            'fr'=>'Wireframes et parcours testables avant le développement.'
          ]) ?></div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <div><strong>Core Web Vitals</strong><br><?= _ft([
            'nl'=>'Snelle laadtijden en SEO-vriendelijk.',
            'en'=>'Fast load times and SEO friendly.',
            'tr'=>'Hızlı yükleme ve SEO dostu.',
            'de'=>'Schnelle Ladezeiten und SEO-freundlich.',
            'fr'=>'Chargements rapides et optimisé SEO.'
          ]) ?></div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <div><strong>Onderhoud</strong><br><?= _ft([
            'nl'=>'Updates, monitoring en support via SLA.',
            'en'=>'Updates, monitoring and support via SLA.',
            'tr'=>'SLA ile güncellemeler, izleme ve destek.',
            'de'=>'Updates, Monitoring und Support per SLA.',
            'fr'=>'Mises à jour, monitoring et support via SLA.'
          ]) ?></div>
        </li>
      </ul>
    </div>

    <div class="card">
      <h2><?= _ft(['nl'=>'Onze tijdlijn','en'=>'Our timeline','tr'=>'Zaman çizelgemiz','de'=>'Unsere Zeitleiste','fr'=>'Notre chronologie']) ?></h2>
      <div class="timeline">
        <div class="tl-item">
          <span class="tl-dot" aria-hidden="true"></span>
          <strong>2024</strong> — <?= function_exists('t') ? t('story_since') : 'Actief sinds 2024' ?>
        </div>
        <div class="tl-item">
          <span class="tl-dot" aria-hidden="true"></span>
          <strong><?= _ft(['nl'=>'Eigen systeem','en'=>'Own system','tr'=>'Kendi sistemimiz','de'=>'Eigenes System','fr'=>'Système maison']) ?></strong> — <?= function_exists('t') ? t('story_model') : 'Maatwerk + eigen systeem' ?>
        </div>
        <div class="tl-item">
          <span class="tl-dot" aria-hidden="true"></span>
          <strong>AI</strong> — <?= function_exists('t') ? t('story_ai') : 'AI-ondersteund' ?>
        </div>
      </div>
      <a class="cta" href="<?= htmlspecialchars(with_lang('/Pages/projects.php'), ENT_QUOTES, 'UTF-8') ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m7 7 10 10M17 7v10H7"/></svg>
        <?= _ft(['nl'=>'Bekijk projecten','en'=>'View projects','tr'=>'Projeleri gör','de'=>'Projekte ansehen','fr'=>'Voir les projets']) ?>
      </a>
    </div>
  </div>
</section>

<!-- TEAM / WAARDEN -->
<section class="section">
  <div class="wrap grid-2">
    <div class="card">
      <h2><?= _ft(['nl'=>'Onze waarden','en'=>'Our values','tr'=>'Değerlerimiz','de'=>'Unsere Werte','fr'=>'Nos valeurs']) ?></h2>
      <ul class="ul-check">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <div><strong><?= _ft(['nl'=>'Transparant','en'=>'Transparent','tr'=>'Şeffaf','de'=>'Transparent','fr'=>'Transparent']) ?></strong><br>
            <?= _ft([
              'nl'=>'Duidelijke scope, planning en tarieven.',
              'en'=>'Clear scope, planning and pricing.',
              'tr'=>'Net kapsam, planlama ve fiyatlandırma.',
              'de'=>'Klarer Scope, Planung und Preise.',
              'fr'=>'Périmètre, planning et tarifs clairs.'
            ]) ?>
          </div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <div><strong><?= _ft(['nl'=>'Kwaliteit','en'=>'Quality','tr'=>'Kalite','de'=>'Qualität','fr'=>'Qualité']) ?></strong><br>
            <?= _ft([
              'nl'=>'Schaalbare code, toegankelijk design.',
              'en'=>'Scalable code, accessible design.',
              'tr'=>'Ölçeklenebilir kod, erişilebilir tasarım.',
              'de'=>'Skalierbarer Code, zugängliches Design.',
              'fr'=>'Code scalable, design accessible.'
            ]) ?>
          </div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <div><strong><?= _ft(['nl'=>'Resultaat','en'=>'Results','tr'=>'Sonuç','de'=>'Ergebnis','fr'=>'Résultats']) ?></strong><br>
            <?= _ft([
              'nl'=>'Focus op conversie en groei.',
              'en'=>'Focus on conversion and growth.',
              'tr'=>'Dönüşüm ve büyümeye odak.',
              'de'=>'Fokus auf Conversion und Wachstum.',
              'fr'=>'Focus sur la conversion et la croissance.'
            ]) ?>
          </div>
        </li>
      </ul>
    </div>

    <div class="card">
      <h2><?= _ft(['nl'=>'Laten we samenwerken','en'=>'Let’s work together','tr'=>'Birlikte çalışalım','de'=>'Lass uns zusammenarbeiten','fr'=>'Travaillons ensemble']) ?></h2>
      <p><?= _ft([
        'nl'=>'Klaar om jouw project te starten of heb je een vraag? Neem gerust contact op — we reageren snel.',
        'en'=>'Ready to start your project or have a question? Get in touch — we reply fast.',
        'tr'=>'Projenize başlamak ya da sorunuz mu var? Bizimle iletişime geçin — hızlı döneriz.',
        'de'=>'Bereit für dein Projekt oder eine Frage? Melde dich — wir antworten schnell.',
        'fr'=>'Prêt à démarrer votre projet ou une question ? Contactez-nous — réponse rapide.'
      ]) ?></p>
      <a class="cta" href="mailto:info@dbdprojects.com" aria-label="E-mail: info@dbdprojects.com">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3 7 9 6 9-6"/><rect x="3" y="5" width="18" height="14" rx="2"/></svg>
        info@dbdprojects.com
      </a>
    </div>
  </div>
</section>

<?php
// Footer includen: eerst root/footer.php, dan Pages/footer.php
$footerRoot = dirname(__DIR__) . '/footer.php';
$footerLocal = __DIR__ . '/footer.php';
if (file_exists($footerRoot)) {
  require_once $footerRoot;
} elseif (file_exists($footerLocal)) {
  require_once $footerLocal;
}
?>

</body>
</html>
