<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config/i18n.php';  // i18n helpers & strings: lang(), t(), with_lang()
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(lang(), ENT_QUOTES, 'UTF-8') ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars(t('brand'), ENT_QUOTES, 'UTF-8') ?> — Custom Websites</title>
  <meta name="description" content="<?= htmlspecialchars(t('meta_description') ?? 'Custom websites, SEO, hosting & maintenance — alles op maat.', ENT_QUOTES, 'UTF-8') ?>">
  <link rel="preload" as="image" href="/Pictures/description-1.jpg" imagesrcset="/Pictures/description-1.jpg 1x" fetchpriority="high">
  <style>
    :root{
      --text-light:#fff;
      --text-muted:rgba(255,255,255,.88);
      --primary:#0284c7;
      --primary-2:#0ea5e9;
      --bg-body:#f8fafc;

      /* overlay chips */
      --chip-bg: rgba(255,255,255,.14);
      --chip-bd: rgba(255,255,255,.35);
      --chip-tx: #fff;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
      background:var(--bg-body);
      color:#0f172a;
      line-height:1.5;
      text-rendering:optimizeLegibility;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }
    a{color:inherit}
    a:focus-visible, .cta:focus-visible { outline:3px solid var(--primary-2); outline-offset:2px; border-radius:12px; }

    /* HERO with parallax background */
    .hero{
      position:relative;
      height:60vh; min-height:440px;
      display:flex; align-items:center; justify-content:center;
      text-align:center; padding:0 20px; overflow:hidden;
      background:url('/Pictures/description-1.jpg') center / cover no-repeat fixed;
      isolation:isolate;
    }
    .hero::after{
      content:""; position:absolute; inset:0;
      background:linear-gradient(180deg, rgba(0,0,0,.45), rgba(0,0,0,.35));
      z-index:0;
    }
    .hero-content{ position:relative; z-index:1; max-width:980px; }
    .hero h1{ margin:0 0 12px; font-size:clamp(2rem,4.5vw,3.2rem); font-weight:900; color:var(--text-light); letter-spacing:.2px; }
    .hero p{ margin:0 auto 16px; font-size:clamp(1rem,1.6vw,1.2rem); line-height:1.65; color:var(--text-muted); max-width:780px; }
    .cta{
      display:inline-block; padding:12px 22px; background:var(--primary); color:#fff;
      font-weight:800; border-radius:12px; text-decoration:none; transition:background .22s ease, transform .08s ease;
      box-shadow:0 10px 22px rgba(14,165,233,.28);
    }
    .cta:hover{ background:var(--primary-2); transform:translateY(-1px); }

    /* White content section */
    .content{ padding:64px 20px 56px; max-width:1100px; margin:0 auto; }
    .content h2{ margin:0 0 18px; font-size:1.8rem; letter-spacing:.2px; }
    .grid{ display:grid; gap:26px; grid-template-columns:1fr; }
    @media(min-width:900px){ .grid{ grid-template-columns:repeat(3,1fr); } }
    .tile{
      background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:18px 16px;
      box-shadow:0 6px 20px rgba(2,6,23,.05);
    }
    .tile h3{ margin:.2rem 0 .4rem; font-size:1.22rem; }
    .tile p{ margin:0; color:#475569; line-height:1.6; }

    /* STORY section with background image (description-2) */
    .story{
      position:relative;
      min-height:52vh;
      display:flex; align-items:center; justify-content:center;
      text-align:center; padding:44px 20px;
      background:url('/Pictures/description-2.jpeg') center / cover no-repeat fixed;
      color:#fff; overflow:hidden; isolation:isolate;
    }
    .story::before{
      content:""; position:absolute; inset:0; z-index:0;
      background:linear-gradient(180deg, rgba(2,6,23,.55), rgba(2,6,23,.40));
    }
    .story-inner{ position:relative; z-index:1; max-width:1000px; }
    .story h2{
      margin:0 0 10px;
      font-size:clamp(1.6rem, 4vw, 2.2rem);
      color:#fff; font-weight:900; letter-spacing:.2px;
    }
    .story p{
      margin:0 auto 12px;
      color:rgba(255,255,255,.9);
      line-height:1.7;
      max-width:880px;
      font-size:clamp(1rem, 1.5vw, 1.1rem);
    }
    .story-badges{
      margin:14px 0 6px;
      display:flex; gap:10px; flex-wrap:wrap; justify-content:center;
    }
    .badge{
      display:inline-flex; align-items:center; gap:8px;
      padding:8px 12px; border-radius:999px;
      background:var(--chip-bg); border:1px solid var(--chip-bd); color:var(--chip-tx);
      backdrop-filter:blur(4px); font-weight:800;
    }
    .story-chips{
      margin:14px 0 18px;
      display:flex; gap:10px; flex-wrap:wrap; justify-content:center;
    }
    .chip{
      display:inline-block; padding:8px 12px; border-radius:999px;
      background:var(--chip-bg); border:1px solid var(--chip-bd); color:var(--chip-tx); font-weight:700;
      backdrop-filter:blur(4px);
    }
    .story .cta{ box-shadow:0 10px 24px rgba(14,165,233,.35); }

    /* Mobile parallax smoother (optional fallback) */
    .parallax-layer{ position:fixed; inset:0; z-index:-1; background:url('/Pictures/description-1.jpg') center / cover no-repeat; transform:translateZ(0); display:none; }
  </style>
</head>
<body>

<?php
// === Navbar (optioneel) ===
$navbar = __DIR__ . '/Pages/navbar.php';
if (is_file($navbar)) {
  include $navbar;
}
?>

<!-- Fallback laag voor mobiele parallax -->
<div class="parallax-layer" aria-hidden="true"></div>

<section class="hero" role="banner" aria-label="<?= htmlspecialchars(t('hero_aria') ?? 'Hero', ENT_QUOTES, 'UTF-8') ?>">
  <div class="hero-content">
    <h1><?= t('hero_title') ?></h1>
    <p><?= t('hero_p1', ['brand' => t('brand')]) ?></p>
    <p><?= t('hero_p2') ?></p>
    <a class="cta" href="<?= htmlspecialchars(with_lang('/Pages/projects.php'), ENT_QUOTES, 'UTF-8') ?>"><?= t('cta_view_projects') ?></a>
  </div>
</section>

<section class="content" aria-labelledby="services-title">
  <h2 id="services-title"><?= t('services_title') ?></h2>
  <div class="grid" role="list">
    <div class="tile" role="listitem">
      <h3><?= t('svc_webdesign') ?></h3>
      <p><?= t('svc_webdesign_desc') ?></p>
    </div>
    <div class="tile" role="listitem">
      <h3><?= t('svc_dev') ?></h3>
      <p><?= t('svc_dev_desc') ?></p>
    </div>
    <div class="tile" role="listitem">
      <h3><?= t('svc_shop') ?></h3>
      <p><?= t('svc_shop_desc') ?></p>
    </div>
    <div class="tile" role="listitem">
      <h3><?= t('svc_cms') ?></h3>
      <p><?= t('svc_cms_desc') ?></p>
    </div>
    <div class="tile" role="listitem">
      <h3><?= t('svc_seo') ?></h3>
      <p><?= t('svc_seo_desc') ?></p>
    </div>
    <div class="tile" role="listitem">
      <h3><?= t('svc_host') ?></h3>
      <p><?= t('svc_host_desc') ?></p>
    </div>
  </div>
</section>

<!-- STORY / WHY & HOW (overlay on image) -->
<section class="story" aria-labelledby="story-title">
  <div class="story-inner">
    <h2 id="story-title"><?= t('story_title') ?></h2>
    <p><?= t('story_p1') ?></p>
    <p><?= t('story_p2') ?></p>

    <div class="story-badges" role="list" aria-label="<?= htmlspecialchars(t('story_highlights') ?? 'Highlights', ENT_QUOTES, 'UTF-8') ?>">
      <span class="badge" role="listitem">📅 <?= t('story_since') ?></span>
      <span class="badge" role="listitem">🤝 <?= t('story_model') ?></span>
      <span class="badge" role="listitem">🤖 <?= t('story_ai') ?></span>
    </div>

    <div class="story-chips" aria-label="<?= htmlspecialchars(t('story_capabilities') ?? 'Capabilities', ENT_QUOTES, 'UTF-8') ?>">
      <span class="chip"><?= t('chip_appointments') ?></span>
      <span class="chip"><?= t('chip_seo') ?></span>
      <span class="chip"><?= t('chip_automation') ?></span>
      <span class="chip"><?= t('chip_analytics') ?></span>
      <span class="chip"><?= t('chip_integrations') ?></span>
      <span class="chip"><?= t('chip_maintenance') ?></span>
    </div>

    <a class="cta" href="<?= htmlspecialchars(with_lang('/Pages/prices.php'), ENT_QUOTES, 'UTF-8') ?>"><?= t('cta_story') ?></a>
  </div>
</section>

<noscript>
  <div style="max-width:1100px;margin:0 auto;padding:16px 20px;color:#334155">
    <?= htmlspecialchars(t('noscript_msg') ?? 'For the best experience, enable JavaScript.', ENT_QUOTES, 'UTF-8') ?>
  </div>
</noscript>

<script>
  (function(){
    var layer = document.querySelector('.parallax-layer');
    var isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
    if (isMobile && layer) layer.style.display = 'block';
    if (!layer || layer.style.display !== 'block') return;
    var lastY = -1;
    function onScroll(){
      var y = window.pageYOffset || document.documentElement.scrollTop;
      if (y === lastY) return; lastY = y;
      layer.style.backgroundPosition = 'center ' + (-y * 0.35) + 'px';
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive:true });
  })();
</script>

<?php
// === Footer ===
$footer = __DIR__ . '/Pages/footer.php';
if (is_file($footer)) {
  include $footer;
}
?>

</body>
</html>
