<?php
// /Pages/services.php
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
$title = (function_exists('t') ? t('nav_services') : 'Services').' — '.$brand;
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(lang()) ?>">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="description" content="<?= _ft([
    'nl'=>"Ontdek wat $brand voor je bouwt: van eenvoudige informatieve websites tot uitgebreide systemen met afspraken, e-mailautomatisering en monitoring.",
    'en'=>"Discover what $brand builds for you: from simple informational sites to advanced systems with bookings, email automation and monitoring.",
    'tr'=>"$brand neler sunar: basit tanıtım sitelerinden randevu, e-posta otomasyonu ve izleme içeren gelişmiş sistemlere.",
    'de'=>"Entdecke, was $brand für dich baut: von einfachen Info-Websites bis zu Systemen mit Terminen, E-Mail-Automatisierung und Monitoring.",
    'fr'=>"Découvrez ce que $brand propose : du site vitrine simple aux systèmes avancés avec rendez-vous, automatisation d’e-mails et monitoring."
  ]) ?>">

  <!-- OG -->
  <meta property="og:title" content="<?= htmlspecialchars($title) ?>">
  <meta property="og:description" content="<?= _ft([
    'nl'=>'Onze aanpak en mogelijkheden — zonder prijzen (die vind je bij Tarieven).',
    'en'=>'Our approach and capabilities — no prices here (see Prices page).',
    'tr'=>'Yaklaşımımız ve yeteneklerimiz — fiyatlar burada değil (Fiyatlar sayfasına bakın).',
    'de'=>'Vorgehen und Möglichkeiten — ohne Preise (siehe Preise-Seite).',
    'fr'=>'Notre approche et nos capacités — sans tarifs (voir la page Tarifs).'
  ]) ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="/Pictures/Logo.png">
  <meta property="og:url" content="<?= htmlspecialchars(with_lang('/Pages/services.php')) ?>">

  <style>
    :root{
      --bg:#ffffff; --text:#0f172a; --muted:#64748b; --border:#e5e7eb;
      --primary-300:#7dd3fc; --primary-500:#0ea5e9; --primary-600:#0284c7; --ring:rgba(14,165,233,.25);
      --chip:#eef2ff; --ok:#16a34a; --warn:#f59e0b;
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

    /* Cards / grids */
    .section{padding:34px 22px}
    .grid-3{display:grid;gap:22px;grid-template-columns:1fr}
    .grid-2{display:grid;gap:22px;grid-template-columns:1fr}
    @media(min-width:900px){ .grid-3{grid-template-columns:repeat(3,1fr)} .grid-2{grid-template-columns:repeat(2,1fr)} }
    .card{
      background:#fff;border:1px solid var(--border); border-radius:18px; padding:20px;
      box-shadow:0 10px 30px rgba(2,132,199,.08);
    }
    .card h2{margin:0 0 8px; font-size:1.25rem}
    .card p{margin:0 0 10px}
    .ul{list-style:none;padding:0;margin:0;display:grid;gap:10px}
    .ul li{display:flex;gap:10px;align-items:flex-start}
    .ul svg{width:18px;height:18px;color:var(--primary-600);margin-top:2px;flex:0 0 auto}
    .muted{color:var(--muted)}

    /* Chips */
    .chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}
    .chip{display:inline-flex;align-items:center;gap:8px;background:var(--chip);border:1px solid #e2e8f0;color:#334155;padding:6px 10px;border-radius:999px;font-weight:600;font-size:.9rem}
    .chip svg{width:16px;height:16px}

    /* CTA button */
    .cta{
      display:inline-flex;align-items:center;gap:10px;margin-top:12px;
      padding:10px 14px;border-radius:12px;border:1px solid var(--border);background:#fff;
      text-decoration:none;color:#0f172a;font-weight:800;transition:.2s; box-shadow:0 8px 18px rgba(2,132,199,.10);
    }
    .cta:hover{border-color:var(--primary-600);color:var(--primary-600);box-shadow:0 12px 28px rgba(2,132,199,.18)}
    .cta svg{width:18px;height:18px}

    /* Timeline */
    .timeline{position:relative;padding-left:24px}
    .timeline::before{content:"";position:absolute;left:8px;top:0;bottom:0;width:2px;background:linear-gradient(var(--primary-300), var(--primary-600))}
    .tl-item{position:relative;margin-bottom:18px}
    .tl-dot{position:absolute;left:-2px;top:4px;width:12px;height:12px;border-radius:999px;background:#fff;border:2px solid var(--primary-600);box-shadow:0 0 0 4px rgba(14,165,233,.12)}

    /* Emphasis blocks */
    .highlight{border-left:4px solid var(--primary-600);padding-left:12px;margin:10px 0;color:#334155}
  </style>
</head>
<body>

<?php if (file_exists(__DIR__ . '/navbar.php')) require_once __DIR__ . '/navbar.php'; ?>

<!-- HERO -->
<section class="hero" role="banner">
  <div class="hero-inner">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="<?= with_lang('/index.php') ?>"><?= t('nav_home') ?></a> ›
      <span><?= t('nav_services') ?></span>
    </nav>
    <h1><?= t('services_title') ?></h1>
    <p class="lead"><?= _ft([
      'nl'=>'Hier lees je wat we precies leveren en hoe het traject werkt. Prijzen vind je op de Tarieven-pagina.',
      'en'=>'Here’s exactly what we deliver and how the process works. Prices are on the Prices page.',
      'tr'=>'Tam olarak neler sunduğumuz ve sürecin nasıl işlediği burada. Fiyatlar “Fiyatlar” sayfasında.',
      'de'=>'Was wir genau liefern und wie der Prozess läuft. Preise stehen auf der Preise-Seite.',
      'fr'=>'Ce que nous livrons et comment cela fonctionne. Les tarifs sont sur la page Tarifs.'
    ]) ?></p>
  </div>
</section>

<!-- WAT WE AANBIEDEN -->
<section class="section">
  <div class="wrap">
    <div class="grid-3">
      <div class="card">
        <h2><?= _ft(['nl'=>'Wat wij aanbieden','en'=>'What we offer','tr'=>'Neler sunuyoruz','de'=>'Was wir anbieten','fr'=>'Ce que nous proposons']) ?></h2>
        <ul class="ul" aria-label="Offer list">
          <?php
            $features = [
              _ft(['nl'=>'Login & Registratie','en'=>'Login & Registration','tr'=>'Giriş & Kayıt','de'=>'Login & Registrierung','fr'=>'Connexion & Inscription']),
              _ft(['nl'=>'Afspraken & reserveringen','en'=>'Appointments & bookings','tr'=>'Randevular & rezervasyonlar','de'=>'Termine & Buchungen','fr'=>'Rendez-vous & réservations']),
              _ft(['nl'=>'E-mails opstellen','en'=>'Drafting emails','tr'=>'E-posta taslağı oluşturma','de'=>'E-Mails verfassen','fr'=>'Rédaction d’e-mails']),
              _ft(['nl'=>'Automatische e-mail antwoorden','en'=>'Automatic email responses','tr'=>'Otomatik e-posta yanıtları','de'=>'Automatische E-Mail-Antworten','fr'=>'Réponses e-mail automatiques']),
              _ft(['nl'=>'Monitoring','en'=>'Monitoring','tr'=>'İzleme','de'=>'Monitoring','fr'=>'Monitoring']),
              _ft(['nl'=>'SEO (zoekmachine optimalisatie)','en'=>'SEO (search engine optimisation)','tr'=>'SEO (arama motoru optimizasyonu)','de'=>'SEO (Suchmaschinenoptimierung)','fr'=>'SEO (référencement)']),
              _ft(['nl'=>'Google Ads (campagnebeheer)','en'=>'Google Ads (campaign mgmt)','tr'=>'Google Ads (kampanya yönetimi)','de'=>'Google Ads (Kampagnen)','fr'=>'Google Ads (gestion de campagnes)']),
              _ft(['nl'=>'Webhosting & design toepassingen','en'=>'Web hosting & design add-ons','tr'=>'Barındırma & tasarım uygulamaları','de'=>'Webhosting & Design-Erweiterungen','fr'=>'Hébergement & add-ons de design']),
              _ft(['nl'=>'…en meer, op maat','en'=>'…and more, tailored','tr'=>'…ve daha fazlası, ihtiyaca özel','de'=>'…und mehr, maßgeschneidert','fr'=>'…et plus, sur mesure']),
            ];
            foreach ($features as $f): ?>
              <li>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                <div><?= $f ?></div>
              </li>
          <?php endforeach; ?>
        </ul>

        <div class="chips" aria-label="Popular combos">
          <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 2v4M16 2v4M3 10h18"/></svg><?= _ft(['nl'=>'Afspraken','en'=>'Appointments','tr'=>'Randevular','de'=>'Termine','fr'=>'Rendez-vous']) ?></span>
          <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 12h18M3 6h18M3 18h18"/></svg><?= _ft(['nl'=>'SEO','en'=>'SEO','tr'=>'SEO','de'=>'SEO','fr'=>'SEO']) ?></span>
          <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 7l-8 8-4-4"/></svg><?= _ft(['nl'=>'Monitoring','en'=>'Monitoring','tr'=>'İzleme','de'=>'Monitoring','fr'=>'Monitoring']) ?></span>
          <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3v7h7"/></svg><?= _ft(['nl'=>'Automatisering','en'=>'Automation','tr'=>'Otomasyon','de'=>'Automatisierung','fr'=>'Automatisation']) ?></span>
        </div>

        <a class="cta" href="<?= with_lang('/Pages/prices.php') ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m7 7 10 10M17 7v10H7"/></svg>
          <?= _ft(['nl'=>'Bekijk tarieven','en'=>'See pricing','tr'=>'Fiyatlara bak','de'=>'Preise ansehen','fr'=>'Voir les tarifs']) ?>
        </a>
      </div>

      <div class="card">
        <h2><?= _ft(['nl'=>'Eenvoudige website','en'=>'Simple website','tr'=>'Basit web sitesi','de'=>'Einfache Website','fr'=>'Site simple']) ?></h2>
        <p class="muted"><?= _ft([
          'nl'=>'Voor wie vooral informatie wil delen. Geen login/registratie/afspraken of e-mailautomatisering nodig. Google Ads en SEO + monitoring zijn natuurlijk mogelijk.',
          'en'=>'For those who mainly share information. No login/register/appointments or email automation needed. Google Ads and SEO + monitoring are possible.',
          'tr'=>'Öncelikle bilgi paylaşmak isteyenler için. Giriş/kayıt/randevu ve e-posta otomasyonu gerekmez. Google Ads ve SEO + izleme elbette mümkün.',
          'de'=>'Für reine Informationsseiten. Kein Login/Registrierung/Termine oder E-Mail-Automatisierung nötig. Google Ads sowie SEO + Monitoring sind möglich.',
          'fr'=>'Pour un site vitrine d’information. Pas de connexion/inscription/rendez-vous ni d’automatisation e-mail nécessaires. Google Ads et SEO + monitoring possibles.'
        ]) ?></p>
        <div class="highlight"><?= _ft([
          'nl'=>'Snel online, onderhoudsvriendelijk en schaalbaar naar later.',
          'en'=>'Fast to launch, low-maintenance and ready to scale later.',
          'tr'=>'Hızlı yayına alma, düşük bakım ve sonra ölçeklenebilir.',
          'de'=>'Schnell online, wartungsarm und später skalierbar.',
          'fr'=>'Mise en ligne rapide, peu de maintenance et évolutif par la suite.'
        ]) ?></div>
      </div>

      <div class="card">
        <h2><?= _ft(['nl'=>'Uitgebreidere oplossing','en'=>'More advanced solution','tr'=>'Daha gelişmiş çözüm','de'=>'Erweiterte Lösung','fr'=>'Solution plus avancée']) ?></h2>
        <p class="muted"><?= _ft([
          'nl'=>'Voor wie via e-mail werkt of afspraken wil beheren. Denk aan kappers (klanten boeken direct), tandartspraktijken (gegevens veilig opslaan, afspraken beheren) of andere dienstverleners.',
          'en'=>'For teams working via email or managing bookings. Think hairdressers (clients book directly), dental practices (store data safely, manage appointments), and other service businesses.',
          'tr'=>'E-posta ile çalışan veya randevu yöneten işletmeler için. Kuaförler (müşteri direkt randevu alır), diş klinikleri (veri güvenli, randevu yönetimi) vb.',
          'de'=>'Für E-Mail-Workflows oder Terminverwaltung. Z. B. Friseure (Kunden buchen direkt), Zahnarztpraxen (Daten sicher speichern, Termine verwalten) u. a.',
          'fr'=>'Pour ceux qui gèrent des emails ou des rendez-vous : coiffeurs (prise directe), cabinets dentaires (données sécurisées, gestion des rendez-vous), etc.'
        ]) ?></p>
        <ul class="ul">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg><div><?= _ft(['nl'=>'Automatische bevestigingen/annuleringen per e-mail','en'=>'Automatic confirmations/cancellations by email','tr'=>'Otomatik onay/iptal e-postaları','de'=>'Automatische Bestätigungen/Stornierungen per E-Mail','fr'=>'Confirmations/annulations automatiques par e-mail']) ?></div></li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg><div><?= _ft(['nl'=>'Veilige opslag van klantgegevens','en'=>'Secure client data storage','tr'=>'Güvenli müşteri veri saklama','de'=>'Sichere Speicherung von Kundendaten','fr'=>'Stockage sécurisé des données clients']) ?></div></li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg><div><?= _ft(['nl'=>'Afspraken door klant of eigenaar te beheren','en'=>'Appointments manageable by client or owner','tr'=>'Randevuları müşteri veya işletme yönetebilir','de'=>'Termine vom Kunden oder Betreiber verwaltbar','fr'=>'Rendez-vous gérables par le client ou le propriétaire']) ?></div></li>
        </ul>
        <a class="cta" href="mailto:info@dbdprojects.com?subject=<?= urlencode(_ft(['nl'=>'Vraag over uitgebreide oplossing','en'=>'Question about advanced solution','tr'=>'Gelişmiş çözüm hakkında soru','de'=>'Frage zur erweiterten Lösung','fr'=>'Question sur la solution avancée'])) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 7 9 6 9-6"/><rect x="3" y="5" width="18" height="14" rx="2"/></svg>
          <?= _ft(['nl'=>'Neem contact op','en'=>'Get in touch','tr'=>'İletişime geçin','de'=>'Kontakt aufnehmen','fr'=>'Nous contacter']) ?>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- CONTACTOPTIES -->
<section class="section">
  <div class="wrap grid-2">
    <div class="card">
      <h2><?= _ft(['nl'=>'Hoe neem je contact op?','en'=>'How to contact us','tr'=>'Bize nasıl ulaşabilirsiniz','de'=>'So kontaktieren Sie uns','fr'=>'Comment nous contacter']) ?></h2>
      <ul class="ul">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
          <div><?= _ft(['nl'=>'Mail naar','en'=>'Email','tr'=>'E-posta','de'=>'E-Mail','fr'=>'E-mail']) ?>: <a href="mailto:info@dbdprojects.com">info@dbdprojects.com</a></div>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
          <div><?= _ft(['nl'=>'Of bestel direct: maak een account, kies je plan en betaal. Wij ontvangen een melding en bellen je.','en'=>'Or buy directly: create an account, pick your plan and pay. We receive a notification and will call you.','tr'=>'Veya doğrudan satın alın: hesap açın, planınızı seçin ve ödeyin. Bildirim alır almaz sizi ararız.','de'=>'Oder direkt kaufen: Konto erstellen, Plan wählen und bezahlen. Wir werden benachrichtigt und rufen Sie an.','fr'=>'Ou achetez directement : créez un compte, choisissez votre offre et payez. Nous recevons une alerte et vous appelons.']) ?></div>
        </li>
      </ul>
      <div class="chips">
        <a class="chip" href="<?= with_lang('/Pages/prices.php') ?>">💳 <?= _ft(['nl'=>'Ga naar plannen','en'=>'Go to plans','tr'=>'Planlara git','de'=>'Zu den Plänen','fr'=>'Voir les offres']) ?></a>
      </div>
    </div>

    <div class="card">
      <h2><?= _ft(['nl'=>'Na aankoop: hoe verloopt het?','en'=>'After purchase: how it works','tr'=>'Satın alma sonrası: süreç','de'=>'Nach dem Kauf: so läuft es','fr'=>'Après achat : déroulement']) ?></h2>
      <div class="timeline">
        <div class="tl-item"><span class="tl-dot" aria-hidden="true"></span><strong><?= _ft(['nl'=>'Intake','en'=>'Intake','tr'=>'Ön görüşme','de'=>'Intake','fr'=>'Entretien']) ?></strong> — <?= _ft(['nl'=>'We plannen een gesprek (meestal 1–2 uur) of zoeken een datum die past.','en'=>'We schedule a call (usually 1–2 hours) or pick a date that suits.','tr'=>'Bir görüşme planlarız (genelde 1–2 saat) veya uygun tarihi belirleriz.','de'=>'Wir planen ein Gespräch (meist 1–2 Std.) oder finden einen passenden Termin.','fr'=>'Nous planifions un appel (1–2h) ou une date qui vous convient.']) ?></div>
        <div class="tl-item"><span class="tl-dot" aria-hidden="true"></span><strong><?= _ft(['nl'=>'Wensen & thema','en'=>'Needs & theme','tr'=>'İstekler & tema','de'=>'Wünsche & Thema','fr'=>'Besoins & thème']) ?></strong> — <?= _ft(['nl'=>'Je deelt ideeën en voorkeuren; we stemmen doel en uitstraling af.','en'=>'You share ideas and preferences; we align on goals and look & feel.','tr'=>'Fikir ve tercihlerinizi paylaşırsınız; hedef ve tasarımda hizalanırız.','de'=>'Sie teilen Ideen & Präferenzen; wir stimmen Ziele und Look & Feel ab.','fr'=>'Vous partagez idées et préférences ; on aligne objectifs et design.']) ?></div>
        <div class="tl-item"><span class="tl-dot" aria-hidden="true"></span><strong><?= _ft(['nl'=>'Ontwerp & bouw','en'=>'Design & build','tr'=>'Tasarım & geliştirme','de'=>'Design & Umsetzung','fr'=>'Design & développement']) ?></strong> — <?= _ft(['nl'=>'We leveren snel een klikbaar ontwerp en bouwen modulair/schaalbaar.','en'=>'We quickly deliver a clickable design and build modular/scalable.','tr'=>'Hızla tıklanabilir tasarım sunar, modüler/ölçeklenebilir geliştiririz.','de'=>'Schnell klickbarer Entwurf, modulare/skalierbare Umsetzung.','fr'=>'Maquette cliquable rapidement, développement modulaire/évolutif.']) ?></div>
        <div class="tl-item"><span class="tl-dot" aria-hidden="true"></span><strong><?= _ft(['nl'=>'Oplevering & livegang','en'=>'Delivery & go-live','tr'=>'Teslim & yayına alma','de'=>'Übergabe & Go-Live','fr'=>'Livraison & mise en ligne']) ?></strong> — <?= _ft(['nl'=>'We testen, leveren op en zetten live. Daarna support volgens gekozen plan.','en'=>'We test, deliver and go live. After that, support per your plan.','tr'=>'Test eder, teslim eder ve yayına alırız. Sonrasında planınıza göre destek.','de'=>'Wir testen, übergeben und gehen live. Danach Support je nach Paket.','fr'=>'Tests, livraison et mise en ligne. Ensuite, support selon l’offre.']) ?></div>
      </div>
    </div>
  </div>
</section>

<!-- EXTRA UITLEG -->
<section class="section">
  <div class="wrap card">
    <h2><?= _ft(['nl'=>'Waarom DBDProjects?','en'=>'Why DBDProjects?','tr'=>'Neden DBDProjects?','de'=>'Warum DBDProjects?','fr'=>'Pourquoi DBDProjects ?']) ?></h2>
    <p><?= _ft([
      'nl'=>'Of je nu een simpele site of een compleet systeem wil: alles wordt volledig op maat gebouwd. We combineren design, development, SEO en automatisering — zodat jij kunt focussen op je bedrijf.',
      'en'=>'Whether you need a simple site or a full system, everything is custom-built. We combine design, development, SEO and automation — so you can focus on your business.',
      'tr'=>'Basit bir site ya da tam bir sistem isteyin; her şey size özel geliştirilir. Tasarım, geliştirme, SEO ve otomasyonu birleştiririz — siz işinize odaklanın.',
      'de'=>'Egal ob einfache Site oder komplettes System: alles maßgeschneidert. Wir vereinen Design, Entwicklung, SEO und Automatisierung — damit Sie sich aufs Geschäft konzentrieren.',
      'fr'=>'Site simple ou système complet : tout est sur mesure. Nous allions design, développement, SEO et automatisation — pour vous concentrer sur votre activité.'
    ]) ?></p>
    <a class="cta" href="<?= with_lang('/Pages/prices.php') ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m7 7 10 10M17 7v10H7"/></svg>
      <?= _ft(['nl'=>'Vergelijk plannen','en'=>'Compare plans','tr'=>'Planları karşılaştır','de'=>'Pläne vergleichen','fr'=>'Comparer les offres']) ?>
    </a>
  </div>
</section>

<?php
// Footer
if (file_exists(dirname(__DIR__) . '/footer.php')) {
  require_once dirname(__DIR__) . '/footer.php';
} elseif (file_exists(__DIR__ . '/footer.php')) {
  require_once __DIR__ . '/footer.php';
}
?>

</body>
</html>
