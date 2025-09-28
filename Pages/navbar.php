<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/i18n.php';

$current = basename($_SERVER['PHP_SELF']);
function is_active(string $file): string {
    global $current;
    return $current === $file ? 'active' : '';
}
$isLogged = isset($_SESSION['user_id']);
?>
<style>
:root{
  --bg:#ffffffcc; --backdrop:blur(10px); --border:#e5e7eb; --text:#0f172a;
  --primary-300:#7dd3fc; --primary-500:#0ea5e9; --primary-600:#0284c7; --ring:rgba(14,165,233,.35);
  --chip:#eef2ff;
}
.db-nav-wrap{position:sticky;top:0;z-index:1000;backdrop-filter:var(--backdrop);background:var(--bg);border-bottom:1px solid var(--border);box-shadow:0 10px 30px rgba(2,132,199,.06);}
.db-nav{max-width:1200px;margin:0 auto;padding:14px 22px;display:flex;align-items:center;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;overflow:visible;}
.db-brand{position:relative;display:flex;align-items:center;gap:0;text-decoration:none;}
.db-logo{width:55px;height:55px;position:relative;}
.db-logo img{opacity:0;width:100%;height:100%;object-fit:cover;}
.db-logo::after{
  content:"";
  position:absolute;
  top:50%;left:50%;
  width:100%;height:100%;
  background:url("/Pictures/Logo.png") center/contain no-repeat;
  transform:translate(-50%,-50%) scale(3.2);
  transform-origin:center;
  pointer-events:none;
}

.db-center{flex:1;display:flex;justify-content:center;}
.db-links{display:flex;gap:30px;align-items:center;}
.db-link{position:relative;color:var(--text);text-decoration:none;font-weight:600;padding:8px 2px;transition:color .2s;}
.db-link:hover{color:var(--primary-600);}
.db-link::after{content:"";position:absolute;left:0;bottom:-2px;height:3px;width:100%;background:var(--primary-600);transform:scaleX(0);transform-origin:left;transition:transform .25s;border-radius:2px;}
.db-link:hover::after{transform:scaleX(1);}
.db-link.active{color:var(--primary-600);}
.db-link.active::after{transform:scaleX(1);}

.db-cta{display:flex;gap:10px;align-items:center;}
.db-btn{text-decoration:none;font-weight:700;padding:9px 14px;border-radius:10px;line-height:1;border:1px solid transparent;transition:all .2s;}
.db-btn--ghost{color:var(--primary-600);border:1px solid var(--primary-300);background:#fff;}
.db-btn--ghost:hover{border-color:var(--primary-600);box-shadow:0 6px 18px var(--ring);}
.db-btn--fill{color:#fff;background:var(--primary-600);border-color:var(--primary-600);box-shadow:0 6px 16px var(--ring);}
.db-btn--fill:hover{background:var(--primary-500);border-color:var(--primary-500);}

.db-burger{display:none;width:40px;height:40px;border-radius:10px;border:1px solid var(--border);background:#fff;align-items:center;justify-content:center;cursor:pointer;margin-left:auto;}
.db-burger span,.db-burger::before,.db-burger::after{display:block;width:18px;height:2px;background:#0f172a;content:"";border-radius:2px;}
.db-burger::before{margin-bottom:5px;}
.db-burger::after{margin-top:5px;}

@media(max-width:900px){
  .db-center{display:none;}
  .db-cta{margin-left:auto;}
  .db-burger{display:flex;}
  .db-center.open{display:flex;flex-direction:column;align-items:flex-start;position:absolute;left:0;right:0;top:60px;margin:0 auto;max-width:1200px;gap:14px;background:#fff;border:1px solid var(--border);border-radius:14px;padding:14px 18px;box-shadow:0 18px 40px rgba(2,132,199,.08);}
}

/* === Taal-modal === */
.lang-trigger{display:inline-flex;align-items:center;gap:8px;cursor:pointer;padding:9px 12px;border-radius:10px;border:1px solid var(--primary-300);background:#fff;color:var(--primary-600);font-weight:800;}
.lang-trigger:hover{border-color:var(--primary-600);box-shadow:0 6px 18px var(--ring);}
.lang-icon{width:18px;height:18px;display:inline-flex;}
.lang-icon svg{width:18px;height:18px;display:block;}
.lang-chev{width:14px;height:14px;display:inline-block;opacity:.8;}

#langOverlay{position:fixed;inset:0;background:rgba(15,23,42,.4);backdrop-filter:blur(2px);z-index:1100;display:none;opacity:0;transition:opacity .2s ease;}
#langOverlay.open{display:block;opacity:1;}
#langModal{position:fixed;left:50%;top:-20%;transform:translate(-50%,-50%);width:min(520px,92vw);background:#fff;border:1px solid #e5e7eb;border-radius:14px;box-shadow:0 30px 80px rgba(2,132,199,.18);z-index:1110;opacity:0;pointer-events:none;}
#langModal.open{animation:dropIn .28s ease forwards;pointer-events:auto;}
@keyframes dropIn{0%{top:-20%;opacity:0;}100%{top:10%;opacity:1;}}
.lang-head{display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid #e5e7eb;}
.lang-title{font-weight:800;color:#0f172a;}
.lang-close{width:36px;height:36px;border-radius:10px;border:1px solid #e5e7eb;background:#fff;cursor:pointer;}
.lang-close:hover{border-color:#94a3b8;}
.lang-body{padding:16px;}
.lang-grid{display:grid;gap:12px;grid-template-columns:1fr 1fr 1fr;}
@media(max-width:560px){.lang-grid{grid-template-columns:1fr 1fr;}}
.lang-item{display:flex;align-items:center;justify-content:space-between;gap:10px;border:1px solid #e5e7eb;border-radius:12px;padding:10px 12px;text-decoration:none;color:#0f172a;font-weight:700;transition:transform .05s ease,border-color .2s ease,box-shadow .2s ease;}
.lang-item:hover{border-color:#0284c7;box-shadow:0 10px 22px rgba(14,165,233,.18);transform:translateY(-1px);}
.lang-item .code{font-size:.85rem;color:#475569;background:var(--chip);padding:4px 8px;border-radius:999px;}
.lang-item.active{border-color:#0284c7;box-shadow:0 10px 22px rgba(14,165,233,.22);}
.lang-foot{padding:12px 16px;border-top:1px solid #e5e7eb;display:flex;justify-content:flex-end;gap:10px;}
.lang-cancel{padding:9px 14px;border-radius:10px;border:1px solid #e5e7eb;background:#fff;cursor:pointer;font-weight:700;}
.lang-cancel:hover{border-color:#94a3b8;}
</style>

<div class="db-nav-wrap">
  <nav class="db-nav">
    <a class="db-brand" href="<?= with_lang('/index.php') ?>" aria-label="<?= t('brand') ?> Home">
      <span class="db-logo">
        <img src="/Pictures/Logo.png" alt="<?= t('brand') ?> logo">
      </span>
    </a>

    <button class="db-burger" aria-label="Menu" type="button"
      onclick="var c=document.getElementById('dbCenter'); if(c){c.classList.toggle('open');}">
      <span></span>
    </button>

    <div id="dbCenter" class="db-center">
      <div class="db-links">
        <a class="db-link <?= is_active('index.php') ?>" href="<?= with_lang('/index.php') ?>"><?= t('nav_home') ?></a>
        <a class="db-link <?= is_active('about.php') ?>" href="<?= with_lang('/Pages/about.php') ?>"><?= t('nav_about') ?></a>
        <a class="db-link <?= is_active('services.php') ?>" href="<?= with_lang('/Pages/services.php') ?>"><?= t('nav_services') ?></a>
        <a class="db-link <?= is_active('projects.php') ?>" href="<?= with_lang('/Pages/projects.php') ?>"><?= t('nav_projects') ?></a>
        <a class="db-link <?= is_active('prices.php') ?>" href="<?= with_lang('/Pages/prices.php') ?>"><?= t('nav_prices') ?></a>
      </div>
    </div>

    <div class="db-cta">
      <?php if(!$isLogged): ?>
        <a class="db-btn db-btn--ghost <?= is_active('login.php') ?>" href="<?= with_lang('/Pages/login.php') ?>"><?= t('nav_login') ?></a>
        <a class="db-btn db-btn--fill <?= is_active('register.php') ?>" href="<?= with_lang('/Pages/register.php') ?>"><?= t('nav_register') ?></a>
      <?php else: ?>
        <a class="db-btn db-btn--ghost" href="<?= with_lang('/Pages/logout.php') ?>"><?= t('nav_logout') ?></a>
      <?php endif; ?>

      <!-- Language trigger -->
      <button type="button" class="lang-trigger" id="langTrigger" aria-haspopup="dialog" aria-controls="langModal" aria-expanded="false"
        title="<?= (lang()==='nl' ? 'Taal kiezen'
                : (lang()==='tr' ? 'Dil seç'
                : (lang()==='de' ? 'Sprache wählen'
                : (lang()==='fr' ? 'Choisir la langue'
                : 'Choose language')))) ?>">
        <span class="lang-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M3 12h18M12 3a15.3 15.3 0 0 1 0 18M12 3a15.3 15.3 0 0 0 0 18"></path>
          </svg>
        </span>
        <span><?= (lang()==='nl' ? 'Taal'
                : (lang()==='tr' ? 'Dil'
                : (lang()==='de' ? 'Sprache'
                : (lang()==='fr' ? 'Langue'
                : 'Language')))) ?></span>
        <span class="lang-chev" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
        </span>
      </button>
    </div>
  </nav>
</div>

<!-- Overlay + Modal -->
<div id="langOverlay" tabindex="-1"></div>

<div id="langModal" role="dialog" aria-modal="true" aria-labelledby="langTitle" aria-describedby="langDesc">
  <div class="lang-head">
    <div>
      <div class="lang-title" id="langTitle">
        <?= (lang()==='nl' ? 'Kies je taal'
            : (lang()==='tr' ? 'Dil seçin'
            : (lang()==='de' ? 'Sprache wählen'
            : (lang()==='fr' ? 'Choisissez votre langue'
            : 'Choose your language')))) ?>
      </div>
      <div id="langDesc" style="color:#64748b;font-size:.95rem;">
        <?= (
            lang()==='nl' ? 'Selecteer een taal voor de website.' :
            (lang()==='tr' ? 'Site için bir dil seçin.' :
            (lang()==='de' ? 'Wählen Sie eine Sprache für die Website.' :
            (lang()==='fr' ? 'Sélectionnez une langue pour le site.' :
            'Select a language for the website.')))
        ) ?>
      </div>
    </div>
    <button class="lang-close" type="button" id="langClose" aria-label="Close">✕</button>
  </div>

  <div class="lang-body">
    <div class="lang-grid">
      <a class="lang-item <?= lang()==='nl'?'active':'' ?>" href="<?= switch_lang_url('nl') ?>"><span>🇳🇱 Nederlands</span><span class="code">NL</span></a>
      <a class="lang-item <?= lang()==='en'?'active':'' ?>" href="<?= switch_lang_url('en') ?>"><span>🇬🇧 English</span><span class="code">EN</span></a>
      <a class="lang-item <?= lang()==='tr'?'active':'' ?>" href="<?= switch_lang_url('tr') ?>"><span>🇹🇷 Türkçe</span><span class="code">TR</span></a>
      <a class="lang-item <?= lang()==='de'?'active':'' ?>" href="<?= switch_lang_url('de') ?>"><span>🇩🇪 Deutsch</span><span class="code">DE</span></a>
      <a class="lang-item <?= lang()==='fr'?'active':'' ?>" href="<?= switch_lang_url('fr') ?>"><span>🇫🇷 Français</span><span class="code">FR</span></a>
    </div>
  </div>

  <div class="lang-foot">
    <button class="lang-cancel" type="button" id="langCancel">
      <?= (lang()==='nl' ? 'Sluiten'
          : (lang()==='tr' ? 'Kapat'
          : (lang()==='de' ? 'Schließen'
          : (lang()==='fr' ? 'Fermer'
          : 'Close')))) ?>
    </button>
  </div>
</div>

<script>
(function(){
  var trigger=document.getElementById('langTrigger'),
      overlay=document.getElementById('langOverlay'),
      modal=document.getElementById('langModal'),
      closeBtn=document.getElementById('langClose'),
      cancel=document.getElementById('langCancel'),
      lastFocus=null;

  function openModal(){
    lastFocus=document.activeElement;
    overlay.classList.add('open');
    modal.classList.add('open');
    trigger && trigger.setAttribute('aria-expanded','true');
    setTimeout(function(){(closeBtn||modal).focus();},60);
    document.addEventListener('keydown',onKey);
    overlay.addEventListener('click',closeModal,{once:true});
  }
  function closeModal(){
    overlay.classList.remove('open');
    modal.classList.remove('open');
    trigger && trigger.setAttribute('aria-expanded','false');
    document.removeEventListener('keydown',onKey);
    if(lastFocus)lastFocus.focus();
  }
  function onKey(e){if(e.key==='Escape')closeModal();}
  if(trigger)trigger.addEventListener('click',function(){
    var isOpen=modal.classList.contains('open');
    if(isOpen)closeModal();else openModal();
  });
  if(closeBtn)closeBtn.addEventListener('click',closeModal);
  if(cancel)cancel.addEventListener('click',closeModal);
})();
</script>
