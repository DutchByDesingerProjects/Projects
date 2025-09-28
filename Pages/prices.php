<?php
// /Pages/prices.php
if (session_status() === PHP_SESSION_NONE) session_start();

/* i18n bootstrap (optioneel) */
if (file_exists(__DIR__ . '/../config/i18n.php')) {
  require_once __DIR__ . '/../config/i18n.php';
}

/* Fallback helpers (alleen als je i18n helpers ontbreken) */
if (!function_exists('lang')) { function lang(): string { return $_GET['lang'] ?? ($_SESSION['lang'] ?? 'nl'); } }
if (!function_exists('_ft')) {
  function _ft(array $map) { $l = function_exists('lang') ? lang() : 'en'; return $map[$l] ?? ($map['en'] ?? reset($map)); }
}
if (!function_exists('with_lang')) {
  function with_lang(string $path): string {
    $l = lang(); $sep = (strpos($path,'?')!==false) ? '&' : '?'; return $path.$sep.'lang='.urlencode($l);
  }
}
if (!function_exists('t')) { function t(string $k){ return $k; } }

$brand = function_exists('t') ? t('brand') : 'DBDProjects';
$title = (function_exists('t') ? t('prices_title') : 'Prices').' — '.$brand;
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(lang()) ?>">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="description" content="<?= _ft([
    'nl'=>"Bekijk de prijzen en pakketten van $brand: Economic, Pro en Business — helder en zonder verrassingen.",
    'en'=>"See $brand pricing: Economic, Pro and Business — clear and predictable.",
    'tr'=>"$brand fiyatları: Economic, Pro ve Business — net ve sürprizsiz.",
    'de'=>"$brand Preise: Economic, Pro und Business — klar und überschaubar.",
    'fr'=>"Tarifs $brand : Economic, Pro et Business — clairs et sans surprise."
  ]) ?>">

  <!-- OG -->
  <meta property="og:title" content="<?= htmlspecialchars($title) ?>">
  <meta property="og:description" content="<?= _ft([
    'nl'=>'Onze pakketten en voorwaarden op een rij.',
    'en'=>'Our packages and terms at a glance.',
    'tr'=>'Paketlerimiz ve koşulların özeti.',
    'de'=>'Unsere Pakete und Konditionen auf einen Blick.',
    'fr'=>'Nos offres et conditions en un coup d’œil.'
  ]) ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="/Pictures/Logo.png">
  <meta property="og:url" content="<?= htmlspecialchars(with_lang('/Pages/prices.php')) ?>">

  <style>
    :root{
      --bg:#ffffff; --text:#0f172a; --muted:#64748b; --border:#e5e7eb;
      --primary-300:#7dd3fc; --primary-500:#0ea5e9; --primary-600:#0284c7; --ring:rgba(14,165,233,.25);
      --chip:#eef2ff; --success:#16a34a; --warning:#b45309;
    }
    *{box-sizing:border-box}
    body{margin:0;background:var(--bg);color:var(--text);font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;line-height:1.6}
    .wrap{max-width:1200px;margin:0 auto;padding:20px}
    /* Hero */
    .hero{padding:64px 22px 28px;background:linear-gradient(180deg, rgba(125,211,252,.15), rgba(2,132,199,.06));border-bottom:1px solid var(--border)}
    .hero-inner{max-width:1200px;margin:0 auto}
    .breadcrumbs{font-size:.95rem;color:#334155;margin-bottom:8px}
    .breadcrumbs a{color:#0f172a;text-decoration:none}
    .breadcrumbs a:hover{color:var(--primary-600)}
    h1{font-size:clamp(1.6rem,2.6vw,2.4rem); line-height:1.2; margin:0}
    .lead{color:var(--muted); margin-top:10px}
    /* Grid */
    .grid{display:grid;gap:22px;grid-template-columns:1fr}
    @media(min-width:900px){ .grid{grid-template-columns:repeat(3,1fr)} }
    /* Card / tier */
    .tier{
      position:relative;background:#fff;border:1px solid var(--border);border-radius:18px;padding:22px;
      box-shadow:0 10px 30px rgba(2,132,199,.08); display:flex; flex-direction:column; gap:14px;
    }
    .tier.popular{border-color:var(--primary-600); box-shadow:0 16px 40px rgba(2,132,199,.18)}
    .tier .badge{
      position:absolute; top:14px; right:14px; font-weight:800; font-size:.8rem;
      padding:6px 10px; border-radius:999px; background:var(--chip); border:1px solid #e2e8f0; color:#334155;
    }
    .tier h2{margin:0 0 4px; font-size:1.35rem}
    .price{font-size:2rem; font-weight:900}
    .per{font-size:.95rem; color:#334155}
    .ul{list-style:none;padding:0;margin:0;display:grid;gap:10px}
    .ul li{display:flex;align-items:flex-start;gap:10px}
    .ul svg{width:18px;height:18px;color:var(--primary-600);margin-top:3px;flex:0 0 auto}
    .muted{color:var(--muted)}
    .note{font-size:.95rem;color:#334155;background:#fff;border:1px solid var(--border);border-radius:12px;padding:12px}
    .cta{
      display:inline-flex;align-items:center;gap:10px;margin-top:auto;
      padding:10px 14px;border-radius:12px;border:1px solid var(--border);background:#fff;
      text-decoration:none;color:#0f172a;font-weight:800;transition:.2s;
      box-shadow:0 8px 18px rgba(2,132,199,.10);
    }
    .cta:hover{border-color:var(--primary-600); color:var(--primary-600); box-shadow:0 12px 28px rgba(2,132,199,.18)}
    .cta svg{width:18px;height:18px}
    /* Compare table */
    .section{padding:34px 22px}
    .table{width:100%;border-collapse:collapse;border:1px solid var(--border);border-radius:14px;overflow:hidden}
    .table th,.table td{padding:12px 14px;border-bottom:1px solid var(--border);text-align:left}
    .table thead th{background:#f8fafc;font-weight:800}
    .ok{display:inline-flex;align-items:center;gap:6px}
    .ok svg{width:16px;height:16px;color:var(--success)}
    .no svg{width:16px;height:16px;color:#ef4444}
    /* FAQ */
    details{background:#fff;border:1px solid var(--border);border-radius:12px;padding:12px 14px}
    details+details{margin-top:10px}
    summary{cursor:pointer;font-weight:800}
  </style>
</head>
<body>

<?php if (file_exists(__DIR__ . '/navbar.php')) require_once __DIR__ . '/navbar.php'; ?>

<section class="hero" role="banner">
  <div class="hero-inner">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="<?= with_lang('/index.php') ?>"><?= function_exists('t') ? t('nav_home') : 'Home' ?></a> ›
      <span><?= function_exists('t') ? t('prices_title') : 'Prices' ?></span>
    </nav>
    <h1><?= function_exists('t') ? t('prices_title') : 'Prices' ?></h1>
    <p class="lead"><?= function_exists('t') ? t('prices_subtitle') : _ft([
      'nl'=>'Kies het pakket dat bij je past — helder en zonder verrassingen.',
      'en'=>'Choose the plan that fits you — clear and without surprises.',
      'tr'=>'Size uygun paketi seçin — net ve sürprizsiz.',
      'de'=>'Wählen Sie das passende Paket — klar und ohne Überraschungen.',
      'fr'=>'Choisissez l’offre qui vous convient — claire et sans surprises.'
    ]) ?></p>
  </div>
</section>

<section class="section">
  <div class="wrap grid">

    <!-- Economic -->
    <article class="tier" aria-labelledby="economic-title">
      <h2 id="economic-title"><?= t('prices_economic') ?></h2>
      <div class="price">€ 250</div>
      <div class="per muted"><?= _ft(['nl'=>'eenmalig','en'=>'one-time','tr'=>'tek sefer','de'=>'einmalig','fr'=>'paiement unique']) ?></div>
      <ul class="ul" aria-label="<?= _ft(['nl'=>'Wat zit erin','en'=>'What’s included','tr'=>'Neler dahil','de'=>'Enthalten','fr'=>'Inclus']) ?>">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
          <div><?= t('prices_economic_desc1') ?></div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
          <div><?= t('prices_economic_desc2') ?></div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
          <div><?= t('prices_economic_desc3') ?></div>
        </li>
      </ul>
      <div class="note">
        <?= t('prices_economic_note') ?>
      </div>
      <a class="cta" href="mailto:info@dbdprojects.com?subject=Interesse%20Economic%20pakket">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 7 9 6 9-6"/><rect x="3" y="5" width="18" height="14" rx="2"/></svg>
        <?= _ft(['nl'=>'Start met Economic','en'=>'Start with Economic','tr'=>'Economic ile başla','de'=>'Mit Economic starten','fr'=>'Commencer avec Economic']) ?>
      </a>
    </article>

    <!-- Pro -->
    <article class="tier popular" aria-labelledby="pro-title">
      <span class="badge"><?= _ft(['nl'=>'Meest gekozen','en'=>'Most popular','tr'=>'En popüler','de'=>'Am beliebtesten','fr'=>'Le plus populaire']) ?></span>
      <h2 id="pro-title"><?= t('prices_pro') ?></h2>
      <div class="price">€ 500</div>
      <div class="per muted"><?= _ft(['nl'=>'eenmalig','en'=>'one-time','tr'=>'tek sefer','de'=>'einmalig','fr'=>'paiement unique']) ?></div>
      <ul class="ul" aria-label="<?= _ft(['nl'=>'Wat zit erin','en'=>'What’s included','tr'=>'Neler dahil','de'=>'Enthalten','fr'=>'Inclus']) ?>">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
          <div><?= t('prices_pro_desc1') ?></div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
          <div><?= t('prices_pro_desc2') ?></div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
          <div><?= t('prices_pro_desc3') ?></div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
          <div><?= t('prices_pro_desc4') ?></div>
        </li>
      </ul>
      <a class="cta" href="mailto:info@dbdprojects.com?subject=Interesse%20Pro%20pakket">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m7 7 10 10M17 7v10H7"/></svg>
        <?= _ft(['nl'=>'Kies Pro','en'=>'Choose Pro','tr'=>'Pro’yu seç','de'=>'Pro wählen','fr'=>'Choisir Pro']) ?>
      </a>
    </article>

    <!-- Business -->
    <article class="tier" aria-labelledby="biz-title">
      <h2 id="biz-title"><?= t('prices_business') ?></h2>
      <div class="price">€ 1.250</div>
      <div class="per muted"><?= _ft(['nl'=>'eenmalig','en'=>'one-time','tr'=>'tek sefer','de'=>'einmalig','fr'=>'paiement unique']) ?></div>
      <ul class="ul" aria-label="<?= _ft(['nl'=>'Wat zit erin','en'=>'What’s included','tr'=>'Neler dahil','de'=>'Enthalten','fr'=>'Inclus']) ?>">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
          <div><?= t('prices_business_desc1') ?></div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
          <div><?= t('prices_business_desc2') ?></div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
          <div><?= t('prices_business_desc3') ?></div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
          <div><?= t('prices_business_desc4') ?></div>
        </li>
      </ul>
      <a class="cta" href="mailto:info@dbdprojects.com?subject=Interesse%20Business%20pakket">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m7 7 10 10M17 7v10H7"/></svg>
        <?= _ft(['nl'=>'Ga voor Business','en'=>'Go Business','tr'=>'Business’a geç','de'=>'Business wählen','fr'=>'Choisir Business']) ?>
      </a>
    </article>

  </div>
</section>

<!-- Vergelijking -->
<section class="section">
  <div class="wrap">
    <h2><?= t('prices_compare_title') ?></h2>
    <div style="overflow:auto">
      <table class="table" aria-label="<?= _ft(['nl'=>'Vergelijkingstabel','en'=>'Comparison table','tr'=>'Karşılaştırma tablosu','de'=>'Vergleichstabelle','fr'=>'Tableau comparatif']) ?>">
        <thead>
          <tr>
            <th><?= _ft(['nl'=>'Functie','en'=>'Feature','tr'=>'Özellik','de'=>'Funktion','fr'=>'Fonction']) ?></th>
            <th><?= t('prices_economic') ?></th>
            <th><?= t('prices_pro') ?></th>
            <th><?= t('prices_business') ?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><?= _ft(['nl'=>'Custom webdesign','en'=>'Custom web design','tr'=>'Özel web tasarım','de'=>'Individuelles Webdesign','fr'=>'Web design sur mesure']) ?></td>
            <?php for ($i=0;$i<3;$i++): ?>
              <td class="ok"><span class="ok">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                <?= _ft(['nl'=>'Ja','en'=>'Yes','tr'=>'Evet','de'=>'Ja','fr'=>'Oui']) ?>
              </span></td>
            <?php endfor; ?>
          </tr>
          <tr>
            <td><?= _ft(['nl'=>'Login/Registratie/Reservaties/Betalingen (op aanvraag)','en'=>'Login/Register/Bookings/Payments (on request)','tr'=>'Giriş/Kayıt/Randevu/Ödemeler (isteğe bağlı)','de'=>'Login/Registrierung/Buchungen/Zahlungen (auf Anfrage)','fr'=>'Connexion/Inscription/Réservations/Paiements (à la demande)']) ?></td>
            <?php for ($i=0;$i<3;$i++): ?>
              <td class="ok"><span class="ok">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                <?= _ft(['nl'=>'Ja','en'=>'Yes','tr'=>'Evet','de'=>'Ja','fr'=>'Oui']) ?>
              </span></td>
            <?php endfor; ?>
          </tr>
          <tr>
            <td><?= _ft(['nl'=>'Aanpassingen na livegang','en'=>'Edits after launch','tr'=>'Yayın sonrası düzenlemeler','de'=>'Änderungen nach Livegang','fr'=>'Modifications après mise en ligne']) ?></td>
            <td>€ 50 <?= _ft(['nl'=>'per wijziging','en'=>'per change','tr'=>'değişiklik başına','de'=>'pro Änderung','fr'=>'par modification']) ?></td>
            <td class="ok"><span class="ok">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
              <?= _ft(['nl'=>'Onbeperkt, € 0','en'=>'Unlimited, € 0','tr'=>'Sınırsız, € 0','de'=>'Unbegrenzt, € 0','fr'=>'Illimité, 0 €']) ?>
            </span></td>
            <td class="ok"><span class="ok">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
              <?= _ft(['nl'=>'Onbeperkt, € 0','en'=>'Unlimited, € 0','tr'=>'Sınırsız, € 0','de'=>'Unbegrenzt, € 0','fr'=>'Illimité, 0 €']) ?>
            </span></td>
          </tr>
          <tr>
            <td><?= _ft(['nl'=>'Jaarlijks onderhoud','en'=>'Yearly maintenance','tr'=>'Yıllık bakım','de'=>'Jährliche Wartung','fr'=>'Maintenance annuelle']) ?></td>
            <td>€ 50/<?= _ft(['nl'=>'jaar','en'=>'year','tr'=>'yıl','de'=>'Jahr','fr'=>'an']) ?></td>
            <td class="ok"><span class="ok">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
              € 0/<?= _ft(['nl'=>'jaar','en'=>'year','tr'=>'yıl','de'=>'Jahr','fr'=>'an']) ?>
            </span></td>
            <td class="ok"><span class="ok">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
              € 0/<?= _ft(['nl'=>'jaar','en'=>'year','tr'=>'yıl','de'=>'Jahr','fr'=>'an']) ?>
            </span></td>
          </tr>
          <tr>
            <td><?= _ft(['nl'=>'Reactietijd op vragen','en'=>'Response time','tr'=>'Yanıt süresi','de'=>'Reaktionszeit','fr'=>'Délai de réponse']) ?></td>
            <td><span class="muted"><?= _ft(['nl'=>'Standaard','en'=>'Standard','tr'=>'Standart','de'=>'Standard','fr'=>'Standard']) ?></span></td>
            <td><?= _ft(['nl'=>'Binnen 2 uur','en'=>'Within 2 hours','tr'=>'En geç 2 saat','de'=>'Innerhalb von 2 Stunden','fr'=>'Sous 2 heures']) ?></td>
            <td><?= _ft(['nl'=>'Binnen 2 uur','en'=>'Within 2 hours','tr'=>'En geç 2 saat','de'=>'Innerhalb von 2 Stunden','fr'=>'Sous 2 heures']) ?></td>
          </tr>
          <tr>
            <td><?= _ft(['nl'=>'Zelf beheren (CMS)','en'=>'Self-manage (CMS)','tr'=>'Kendin yönet (CMS)','de'=>'Selbst verwalten (CMS)','fr'=>'Gestion autonome (CMS)']) ?></td>
            <td class="no"><span class="no"><svg viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg><?= _ft(['nl'=>'Nee','en'=>'No','tr'=>'Hayır','de'=>'Nein','fr'=>'Non']) ?></span></td>
            <td class="no"><span class="no"><svg viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg><?= _ft(['nl'=>'Nee','en'=>'No','tr'=>'Hayır','de'=>'Nein','fr'=>'Non']) ?></span></td>
            <td class="ok"><span class="ok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg><?= _ft(['nl'=>'Ja','en'=>'Yes','tr'=>'Evet','de'=>'Ja','fr'=>'Oui']) ?></span></td>
          </tr>
          <tr>
            <td><?= _ft(['nl'=>'Automatische e-mails (bevestiging/annulering)','en'=>'Automatic emails (confirmation/cancellation)','tr'=>'Otomatik e-postalar (onay/iptal)','de'=>'Automatische E-Mails (Bestätigung/Stornierung)','fr'=>'E-mails automatiques (confirmation/annulation)']) ?></td>
            <td class="no"><span class="no"><svg viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg><?= _ft(['nl'=>'Nee','en'=>'No','tr'=>'Hayır','de'=>'Nein','fr'=>'Non']) ?></span></td>
            <td class="no"><span class="no"><svg viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg><?= _ft(['nl'=>'Nee','en'=>'No','tr'=>'Hayır','de'=>'Nein','fr'=>'Non']) ?></span></td>
            <td class="ok"><span class="ok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg><?= _ft(['nl'=>'Ja','en'=>'Yes','tr'=>'Evet','de'=>'Ja','fr'=>'Oui']) ?></span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- FAQ / Kleine lettertjes -->
<section class="section">
  <div class="wrap">
    <h2><?= t('prices_faq_title') ?></h2>

    <details>
      <summary><?= t('prices_faq_sys') ?></summary>
      <p class="muted"><?= t('prices_faq_sys_ans') ?></p>
    </details>

    <details>
      <summary><?= t('prices_faq_edit') ?></summary>
      <p class="muted"><?= t('prices_faq_edit_ans') ?></p>
    </details>

    <details>
      <summary><?= t('prices_faq_maint') ?></summary>
      <p class="muted"><?= t('prices_faq_maint_ans') ?></p>
    </details>

    <details>
      <summary><?= t('prices_faq_resp') ?></summary>
      <p class="muted"><?= t('prices_faq_resp_ans') ?></p>
    </details>

    <details>
      <summary><?= t('prices_faq_cms') ?></summary>
      <p class="muted"><?= t('prices_faq_cms_ans') ?></p>
    </details>

    <p class="note" style="margin-top:14px">
      <?= t('prices_note') ?>
    </p>
  </div>
</section>

<?php
// Footer insluiten (zoals bij about.php)
if (file_exists(dirname(__DIR__) . '/footer.php')) {
  require_once dirname(__DIR__) . '/footer.php';
} elseif (file_exists(__DIR__ . '/footer.php')) {
  require_once __DIR__ . '/footer.php';
}
?>

</body>
</html>
