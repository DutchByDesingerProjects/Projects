<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../config/i18n.php'; // lang(), t(), with_lang()
require_once __DIR__ . '/db.php';             // $pdo of db()

// --- DB helper ---
if (!function_exists('db')) {
  function db(): PDO {
    if (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) return $GLOBALS['pdo'];
    throw new RuntimeException('DB-verbinding niet gevonden. Zorg dat Pages/db.php $pdo of db() levert.');
  }
}

$pdo = db();
$curLang = lang(); // 'nl','en','tr','de','fr'

// ---------- Data laden (met fallback als project_i18n niet bestaat) ----------
$projects = [];
try {
  $sql = "
  SELECT
    p.id, p.slug, p.image_file, p.target_url, p.sort_order,
    COALESCE(tl.name, te.name, ta.name) AS display_name,
    COALESCE(tl.hover_text, te.hover_text, ta.hover_text, tl.name, te.name, ta.name) AS hover_label
  FROM projects p
  LEFT JOIN project_i18n tl ON tl.project_id = p.id AND tl.lang = :cur
  LEFT JOIN project_i18n te ON te.project_id = p.id AND te.lang = 'en'
  LEFT JOIN project_i18n ta ON ta.project_id = p.id
  WHERE p.is_active = 1
  GROUP BY p.id
  ORDER BY p.sort_order ASC, p.id ASC
  ";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([':cur' => $curLang]);
  $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  if ($e->getCode() === '42S02') {
    $stmt = $pdo->query("
      SELECT id, slug, image_file, target_url, sort_order
      FROM projects
      WHERE is_active = 1
      ORDER BY sort_order ASC, id ASC
    ");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
      $projects[] = [
        'id'           => $r['id'],
        'slug'         => $r['slug'],
        'image_file'   => $r['image_file'],
        'target_url'   => $r['target_url'],
        'sort_order'   => $r['sort_order'],
        'display_name' => $r['slug'],
        'hover_label'  => $r['slug'],
      ];
    }
  } else {
    throw $e;
  }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($curLang) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= t('brand') ?> — <?= t('nav_projects') ?></title>
  <style>
    :root{
      --bg:#f8fafc;
      --card:#ffffff;
      --bd:#e5e7eb;
      --tx:#0f172a;
      --muted:#64748b;
      --primary:#0ea5e9;
      --shadow:0 10px 25px rgba(2,6,23,.08);
      --shadow-hover:0 16px 40px rgba(2,6,23,.12);
      --radius:14px;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
      background:var(--bg);
      color:var(--tx);
      -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale;
    }
    .wrap{max-width:1200px;margin:0 auto;padding:28px 16px 60px;}
    h1{
      margin:6px 0 6px;
      font-size:clamp(1.4rem,3vw,1.9rem);
      letter-spacing:.2px;
    }
    .subtitle{
      margin:0 0 18px;
      color:var(--muted);
      font-size:.95rem;
    }

    /* Responsive grid: compact & professioneel */
    .grid{
      display:grid;
      gap:16px;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      align-items:start;
    }

    /* Card */
    .card{
      position:relative;
      border:1px solid var(--bd);
      border-radius:var(--radius);
      background:var(--card);
      box-shadow:var(--shadow);
      overflow:hidden;
      transition:transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }
    .card:hover{
      transform:translateY(-4px);
      box-shadow:var(--shadow-hover);
      border-color:#dbe1ea;
    }

    /* Thumbnail: consistente verhouding en hoogte */
    .thumb{
      position:relative;
      aspect-ratio:4/3;        /* compacter dan 16/10 */
      overflow:hidden;
      background:#0b1220;
    }
    .thumb img{
      width:100%; height:100%;
      object-fit:cover;
      display:block;
      transform:scale(1.01);
      transition:transform .35s ease, filter .35s ease, opacity .25s ease;
      opacity:.98;
    }
    .card:hover .thumb img{ transform:scale(1.06); filter:contrast(1.04) saturate(1.04); opacity:1; }

    /* Overlay met titel + external-icoon */
    .overlay{
      position:absolute; inset:0;
      display:flex; align-items:flex-end;
      background:linear-gradient(180deg, rgba(0,0,0,0) 40%, rgba(2,6,23,.65) 100%);
      color:#fff; padding:12px;
      opacity:0; transition:opacity .22s ease;
    }
    .card:hover .overlay{ opacity:1; }
    .titlebar{
      width:100%; display:flex; align-items:center; justify-content:space-between; gap:10px;
    }
    .name{
      font-weight:800; font-size:1rem; line-height:1.25; letter-spacing:.2px;
      text-shadow:0 2px 10px rgba(0,0,0,.45);
      overflow:hidden; white-space:nowrap; text-overflow:ellipsis;
      max-width:85%;
    }
    .ext{
      display:inline-grid; place-items:center;
      width:36px; height:36px; border-radius:10px;
      background:rgba(255,255,255,.12);
      border:1px solid rgba(255,255,255,.28);
      backdrop-filter:blur(6px);
      font-weight:900;
      text-decoration:none; color:#fff;
    }

    /* Meta onder de afbeelding: compact */
    .meta{
      display:flex; align-items:center; justify-content:space-between;
      padding:10px 12px;
      border-top:1px solid var(--bd);
      gap:10px;
    }
    .hint{
      color:var(--muted);
      font-size:.9rem;
      overflow:hidden; white-space:nowrap; text-overflow:ellipsis;
    }
    .visit{
      display:inline-block; padding:8px 12px; border-radius:10px; font-weight:800;
      color:#fff; background:var(--primary); text-decoration:none;
      box-shadow:0 8px 20px rgba(14,165,233,.22);
      font-size:.9rem;
    }
    .visit:hover{ filter:brightness(1.06); }

    /* Kleine schermen: iets meer lucht */
    @media (max-width:420px){
      .grid{ gap:14px; }
      .visit{ padding:7px 11px; }
    }
  </style>
</head>
<body>
<?php
$navbar = __DIR__ . '/navbar.php';
if (is_file($navbar)) include $navbar;
?>
<div class="wrap">
  <h1><?= t('nav_projects') ?></h1>
  <p class="subtitle"><?= t('hero_p1', ['brand' => t('brand')]) ?></p>

  <div class="grid">
    <?php foreach ($projects as $p):
      $imgSrc = '/projectpictures/' . ltrim((string)$p['image_file'], '/');
      $title  = $p['display_name'] ?: $p['slug'];
      $hover  = $p['hover_label'] ?: $title;
      $url    = $p['target_url'];
    ?>
      <article class="card">
        <a class="thumb" href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener nofollow"
           aria-label="<?= htmlspecialchars($title) ?>">
          <img
            src="<?= htmlspecialchars($imgSrc) ?>"
            alt="<?= htmlspecialchars($title) ?>"
            loading="lazy" decoding="async"
          >
          <div class="overlay" title="<?= htmlspecialchars($hover) ?>">
            <div class="titlebar">
              <div class="name"><?= htmlspecialchars($title) ?></div>
              <span class="ext" aria-hidden="true">↗︎</span>
            </div>
          </div>
        </a>
        <div class="meta">
          <div class="hint" title="<?= htmlspecialchars($title) ?>"><?= htmlspecialchars($title) ?></div>
          <a class="visit" href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener nofollow"><?= t('nav_projects') ?></a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>

<?php
$footer = __DIR__ . '/footer.php';
if (is_file($footer)) include $footer;
?>
</body>
</html>
