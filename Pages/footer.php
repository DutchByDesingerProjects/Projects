<?php
$year = date('Y');
/** Kleine inline vertaalhelper voor footer-teksten zonder t()-keys */
if (!function_exists('_ft')) {
  function _ft(array $map) {
    $l = function_exists('lang') ? lang() : 'en';
    return $map[$l] ?? ($map['en'] ?? reset($map));
  }
}
?>
<style>
/* === FOOTER (DBDProjects) === */
:root{
  --footer-bg:#ffffff;
  --footer-text:#0f172a;
  --footer-muted:#64748b;
  --border:#e5e7eb;
  --primary-300:#7dd3fc;
  --primary-500:#0ea5e9;
  --primary-600:#0284c7;
  --ring:rgba(14,165,233,.25);
}
.db-footer{
  position:relative;
  background:var(--footer-bg);
  border-top:1px solid var(--border);
  font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
  color:var(--footer-text);
}
.db-footer::before{
  content:""; position:absolute; left:0; right:0; top:0; height:3px;
  background:linear-gradient(90deg, var(--primary-300), var(--primary-600));
  opacity:.55;
}
.dbf-wrap{ max-width:1200px; margin:0 auto; padding:36px 22px 18px; }
.dbf-grid{ display:grid; gap:26px; grid-template-columns:1fr; }
@media(min-width:900px){ .dbf-grid{ grid-template-columns: 1.1fr .9fr 1fr; } }

/* Brand */
.dbf-brand{ display:flex; flex-direction:column; gap:12px; }
.dbf-brand-head{ display:flex; align-items:center; gap:10px; text-decoration:none; }

/* >>> Nieuw: echte logo-weergave zoals navbar <<< */
.dbf-logo{
  width:55px; height:55px; position:relative; border-radius:12px;
  /* geen gradient meer, schaduw mag */
  box-shadow:0 6px 18px var(--ring);
  overflow:hidden;
}
.dbf-logo img{
  opacity:0; /* houdt layout & alt-tekst, maar visueel tonen we ::after */
  width:100%; height:100%; object-fit:cover; display:block;
}
.dbf-logo::after{
  content:"";
  position:absolute;
  inset:0;
  background:url("/Pictures/Logo.png") center/contain no-repeat;
}

.dbf-brand-name{ font-weight:900; letter-spacing:.3px; font-size:1.1rem; }
.dbf-tagline{ color:var(--footer-muted); line-height:1.6; }

/* Columns */
.dbf-col h4{
  margin:4px 0 10px; font-size:0.95rem; text-transform:uppercase;
  letter-spacing:.08em; color:#334155;
}
.dbf-links, .dbf-contact{ list-style:none; padding:0; margin:0; display:grid; gap:8px; }
.dbf-links a{ color:var(--footer-text); text-decoration:none; font-weight:600; }
.dbf-links a:hover{ color:var(--primary-600); }

/* Contact */
.dbf-contact li{ display:flex; gap:8px; align-items:center; color:var(--footer-muted); }
.dbf-contact a{ color:var(--footer-text); text-decoration:none; font-weight:700; }
.dbf-contact a:hover{ color:var(--primary-600); }
.dbf-ico{ width:18px; height:18px; display:inline-flex; }

/* Social */
.dbf-social{ display:flex; gap:10px; margin-top:10px; }
.dbf-social a{
  width:36px; height:36px; border-radius:999px; border:1px solid var(--border);
  display:inline-flex; align-items:center; justify-content:center;
  text-decoration:none; color:#0f172a; transition:all .2s; background:#fff;
}
.dbf-social a:hover{ border-color:var(--primary-600); color:var(--primary-600); box-shadow:0 8px 18px var(--ring); }

/* Bottom bar */
.dbf-bottom{
  margin-top:22px; padding-top:14px; border-top:1px solid var(--border);
  display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;
  color:#334155; font-size:.95rem;
}
.dbf-top{
  display:inline-flex; align-items:center; gap:8px;
  padding:8px 12px; border-radius:999px; border:1px solid var(--border); background:#fff;
  color:#0f172a; text-decoration:none; font-weight:700; transition:all .2s;
}
.dbf-top:hover{ border-color:var(--primary-600); color:var(--primary-600); box-shadow:0 8px 18px var(--ring); }
.dbf-top svg{ width:16px; height:16px; }

/* compact on mobile */
@media(max-width:600px){
  .dbf-bottom{ flex-direction:column-reverse; align-items:flex-start; gap:10px; }
}
</style>

<footer class="db-footer">
  <div class="dbf-wrap">
    <div class="dbf-grid">

      <!-- Brand -->
      <div class="dbf-col dbf-brand">
        <a class="dbf-brand-head" href="<?= function_exists('with_lang') ? with_lang('/index.php') : '/index.php' ?>" aria-label="<?= function_exists('t') ? t('brand') : 'DBDProjects' ?> Home">
          <span class="dbf-logo">
            <!-- Opacity 0 voor layout/alt, visueel via ::after -->
            <img src="/Pictures/Logo.png" alt="<?= function_exists('t') ? t('brand').' logo' : 'DBDProjects logo' ?>">
          </span>
          <span class="dbf-brand-name"><?= function_exists('t') ? t('brand') : 'DBDProjects' ?></span>
        </a>
        <p class="dbf-tagline">
          <?= _ft([
            'nl' => 'Wij ontwerpen en bouwen maatwerk websites met focus op conversie, performance en schaalbaarheid.',
            'en' => 'We design & build bespoke websites focused on conversion, performance and scalability.',
            'tr' => 'Dönüşüm, performans ve ölçeklenebilirliğe odaklanan özel web siteleri tasarlıyor ve geliştiriyoruz.',
            'de' => 'Wir entwerfen und entwickeln maßgeschneiderte Websites mit Fokus auf Conversion, Performance und Skalierbarkeit.',
            'fr' => 'Nous concevons et développons des sites web sur mesure, axés sur la conversion, la performance et l’évolutivité.',
          ]) ?>
        </p>
        <div class="dbf-social" aria-label="<?= _ft(['nl'=>'Volg ons','en'=>'Follow us','tr'=>'Bizi takip edin','de'=>'Folgen Sie uns','fr'=>'Suivez-nous']) ?>">
          <a href="#" title="Instagram" aria-label="Instagram">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37Z"/><circle cx="17.5" cy="6.5" r="1.25"/></svg>
          </a>
          <a href="#" title="LinkedIn" aria-label="LinkedIn">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5C4.98 4.88 3.86 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM.5 8h4V23h-4V8zm7.5 0h3.8v2.05h.05c.53-1 1.83-2.05 3.76-2.05 4.02 0 4.77 2.65 4.77 6.1V23h-4v-5.9c0-1.41-.03-3.23-1.97-3.23-1.97 0-2.27 1.54-2.27 3.13V23h-4V8z"/></svg>
          </a>
          <a href="#" title="GitHub" aria-label="GitHub">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 .5A11.5 11.5 0 0 0 .5 12.2c0 5.19 3.37 9.6 8.05 11.16.6.11.82-.27.82-.58l-.02-2.02c-3.28.73-3.97-1.41-3.97-1.41-.55-1.42-1.35-1.8-1.35-1.8-1.1-.77.08-.75.08-.75 1.22.09 1.86 1.28 1.86 1.28 1.08 1.89 2.83 1.35 3.52 1.04.11-.8.42-1.35.76-1.66-2.62-.3-5.38-1.34-5.38-5.96 0-1.32.46-2.4 1.22-3.25-.12-.3-.53-1.52.11-3.17 0 0 .99-.32 3.25 1.24a11.2 11.2 0 0 1 5.92 0c2.26-1.56 3.25-1.24 3.25-1.24.64 1.65.23 2.87.11 3.17.76.85 1.22 1.93 1.22 3.25 0 4.63-2.77 5.65-5.41 5.95.43.38.82 1.12.82 2.27l-.01 3.37c0 .32.21.7.83.58A11.7 11.7 0 0 0 23.5 12.2 11.5 11.5 0 0 0 12 .5Z"/></svg>
          </a>
        </div>
      </div>

      <!-- Navigatie -->
      <div class="dbf-col">
        <h4><?= _ft(['nl'=>'Navigatie','en'=>'Navigation','tr'=>'Navigasyon','de'=>'Navigation','fr'=>'Navigation']) ?></h4>
        <ul class="dbf-links">
          <li><a href="<?= function_exists('with_lang') ? with_lang('/index.php') : '/index.php' ?>"><?= function_exists('t') ? t('nav_home') : 'Home' ?></a></li>
          <li><a href="<?= function_exists('with_lang') ? with_lang('/Pages/about.php') : '/Pages/about.php' ?>"><?= function_exists('t') ? t('nav_about') : 'About' ?></a></li>
          <li><a href="<?= function_exists('with_lang') ? with_lang('/Pages/services.php') : '/Pages/services.php' ?>"><?= function_exists('t') ? t('nav_services') : 'Services' ?></a></li>
          <li><a href="<?= function_exists('with_lang') ? with_lang('/Pages/projects.php') : '/Pages/projects.php' ?>"><?= function_exists('t') ? t('nav_projects') : 'Projects' ?></a></li>
          <li><a href="<?= function_exists('with_lang') ? with_lang('/Pages/prices.php') : '/Pages/prices.php' ?>"><?= function_exists('t') ? t('nav_prices') : 'Prices' ?></a></li>
          <?php if (!isset($_SESSION['user_id'])): ?>
            <li><a href="<?= function_exists('with_lang') ? with_lang('/Pages/login.php') : '/Pages/login.php' ?>"><?= function_exists('t') ? t('nav_login') : 'Login' ?></a></li>
            <li><a href="<?= function_exists('with_lang') ? with_lang('/Pages/register.php') : '/Pages/register.php' ?>"><?= function_exists('t') ? t('nav_register') : 'Register' ?></a></li>
          <?php else: ?>
            <li><a href="<?= function_exists('with_lang') ? with_lang('/Pages/logout.php') : '/Pages/logout.php' ?>"><?= function_exists('t') ? t('nav_logout') : 'Logout' ?></a></li>
          <?php endif; ?>
        </ul>
      </div>

      <!-- Contact -->
      <div class="dbf-col">
        <h4><?= _ft(['nl'=>'Contact','en'=>'Contact','tr'=>'İletişim','de'=>'Kontakt','fr'=>'Contact']) ?></h4>
        <ul class="dbf-contact">
          <li>
            <span class="dbf-ico" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            </span>
            <span><?= _ft(['nl'=>'E-mail','en'=>'Email','tr'=>'E-posta','de'=>'E-Mail','fr'=>'E-mail']) ?>:
              <a href="mailto:info@dbdprojects.com">info@dbdprojects.com</a>
            </span>
          </li>
          <li>
            <span class="dbf-ico" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.89.31 1.76.57 2.6a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.48-1.09a2 2 0 0 1 2.11-.45c.84.26 1.71.45 2.6.57A2 2 0 0 1 22 16.92z"/></svg>
            </span>
            <span><?= _ft(['nl'=>'Telefoon','en'=>'Phone','tr'=>'Telefon','de'=>'Telefon','fr'=>'Téléphone']) ?>:
              <a href="tel:+32470000000">+32 470 00 00 00</a>
            </span>
          </li>
          <li>
            <span class="dbf-ico" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 6-9 12-9 12S3 16 3 10a9 9 0 1 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <span><?= _ft(['nl'=>'Adres','en'=>'Address','tr'=>'Adres','de'=>'Adresse','fr'=>'Adresse']) ?>:
              Brusselsesteenweg 1, 1000 Brussel
            </span>
          </li>
        </ul>
      </div>

    </div>

    <div class="dbf-bottom">
      <div>© <?= $year ?> <?= function_exists('t') ? t('brand') : 'DBDProjects' ?> — <?= _ft(['nl'=>'Alle rechten voorbehouden.','en'=>'All rights reserved.','tr'=>'Tüm hakları saklıdır.','de'=>'Alle Rechte vorbehalten.','fr'=>'Tous droits réservés.']) ?></div>

      <a href="#" class="dbf-top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;" aria-label="<?= _ft(['nl'=>'Naar boven','en'=>'Back to top','tr'=>'Başa dön','de'=>'Nach oben','fr'=>'Haut de page']) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 15-6-6-6 6"/><path d="M12 21V9"/></svg>
        <?= _ft(['nl'=>'Naar boven','en'=>'Back to top','tr'=>'Başa dön','de'=>'Nach oben','fr'=>'Haut de page']) ?>
      </a>
    </div>
  </div>
</footer>
