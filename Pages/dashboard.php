<?php
declare(strict_types=1);
session_start();

// i18n in /config
require_once dirname(__DIR__) . '/config/i18n.php';
// db.php in dezelfde map (Pages)
require_once __DIR__ . '/db.php';

// ===== DB helper =====
if (!function_exists('db')) {
  function db(): PDO {
    if (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) return $GLOBALS['pdo'];
    throw new RuntimeException('DB-verbinding niet gevonden. Zorg dat Pages/db.php $pdo of db() levert.');
  }
}
$pdo = db();

// ===== Auth: ingelogd? =====
if (empty($_SESSION['user_id'])) {
  http_response_code(302);
  header('Location: ' . with_lang('/Pages/login.php'));
  exit;
}

// ===== Role check: alleen Admin =====
$userId = (int)$_SESSION['user_id'];
$role   = $_SESSION['role'] ?? null;

if ($role === null) {
  $stmt = $pdo->prepare('SELECT role FROM users WHERE id = ? LIMIT 1');
  $stmt->execute([$userId]);
  $role = $stmt->fetchColumn() ?: 'Default';
  $_SESSION['role'] = $role; // cache in session
}

if ($role !== 'Admin') {
  http_response_code(403);
  ?><!DOCTYPE html>
  <html lang="<?= htmlspecialchars(lang()) ?>">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Forbidden</title>
    <style>
      body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:#f8fafc;color:#0f172a;display:grid;place-items:center;height:100vh}
      .box{max-width:560px;background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:24px;box-shadow:0 20px 60px rgba(0,0,0,.08);text-align:center}
      .btn{display:inline-block;margin-top:14px;padding:10px 14px;border-radius:10px;background:#0ea5e9;color:#fff;text-decoration:none;font-weight:800}
    </style>
  </head>
  <body>
    <div class="box">
      <h1>403 — Geen toegang</h1>
      <p>Alleen <strong>Admin</strong> mag deze pagina bekijken.</p>
      <a class="btn" href="<?= with_lang('/') ?>">Terug naar home</a>
    </div>
  </body>
  </html><?php
  exit;
}

// ===== CSRF =====
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf'];

$err = [];
$ok  = "";

// ===== Helpers =====
function post(string $k, string $default=''): string { return trim($_POST[$k] ?? $default); }
function isValidUrl(string $u): bool { return (bool)preg_match('~^https?://~i', $u); }

// ===== Acties (alleen bereikbaar voor Admin door check hierboven) =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
    $err[] = 'Ongeldige sessie (CSRF).';
  } else {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_project') {
      $slug       = strtolower(preg_replace('~[^a-z0-9\-]+~i', '-', post('slug')));
      $target_url = post('target_url');
      $sort_order = (int)($_POST['sort_order'] ?? 0);
      $is_active  = isset($_POST['is_active']) ? 1 : 0;

      if ($slug === '')             $err[] = 'Slug is verplicht.';
      if (!isValidUrl($target_url)) $err[] = 'Ongeldige URL.';

      // Afbeelding: upload of bestandsnaam
      $image_file = trim($_POST['image_file_text'] ?? '');
      $uploadOk   = false;
      if (!empty($_FILES['image_file']['name'])) {
        $up = $_FILES['image_file'];
        if ($up['error'] === UPLOAD_ERR_OK) {
          $ext = strtolower(pathinfo($up['name'], PATHINFO_EXTENSION));
          if (!in_array($ext, ['jpg','jpeg','png','webp'])) {
            $err[] = 'Alleen JPG/PNG/WEBP.';
          } else {
            $safe = preg_replace('~[^a-z0-9\-\._]~i', '_', pathinfo($up['name'], PATHINFO_BASENAME));
            $destDir = dirname(__DIR__) . '/projectpictures';
            if (!is_dir($destDir)) @mkdir($destDir, 0775, true);
            $dest = $destDir . '/' . $safe;
            if (move_uploaded_file($up['tmp_name'], $dest)) {
              $image_file = $safe;
              $uploadOk = true;
            } else {
              $err[] = 'Upload mislukt.';
            }
          }
        } else {
          $err[] = 'Upload error code: ' . $up['error'];
        }
      }
      if (!$uploadOk && $image_file === '') $err[] = 'Afbeelding vereist (upload of bestandsnaam).';

      // Vertalingen
      $langs = ['en','nl','tr','de','fr'];
      $names = []; $hovers = [];
      foreach ($langs as $L) {
        $names[$L]  = trim($_POST["name_$L"]  ?? '');
        $hovers[$L] = trim($_POST["hover_$L"] ?? '');
      }
      if ($names['en'] === '' && $names[$_POST['pref_lang'] ?? 'en'] === '') {
        $err[] = 'Minstens één naam invullen (bijv. EN).';
      }

      if (!$err) {
        $pdo->beginTransaction();
        try {
          $q = $pdo->prepare("INSERT INTO projects (slug, image_file, target_url, is_active, sort_order) VALUES (?,?,?,?,?)");
          $q->execute([$slug, $image_file, $target_url, $is_active, $sort_order]);
          $pid = (int)$pdo->lastInsertId();

          // project_i18n mag ontbreken; daarom try/catch
          try {
            $qi = $pdo->prepare("INSERT INTO project_i18n (project_id, lang, name, hover_text) VALUES (?,?,?,?)");
            foreach ($langs as $L) {
              if ($names[$L] !== '' || $hovers[$L] !== '') {
                $qi->execute([$pid, $L, ($names[$L] ?: $names['en'] ?: $slug), ($hovers[$L] ?: null)]);
              }
            }
          } catch (PDOException $ie) {
            if ($ie->getCode() !== '42S02') throw $ie; // 42S02 = tabel niet gevonden
          }

          $pdo->commit();
          $ok = 'Project toegevoegd.';
        } catch (Throwable $e) {
          $pdo->rollBack();
          if (str_contains($e->getMessage(), 'ux_projects_slug')) {
            $err[] = 'Slug bestaat al.';
          } else {
            $err[] = 'DB-fout: ' . $e->getMessage();
          }
        }
      }
    }

    if ($action === 'delete_project') {
      $pid = (int)($_POST['project_id'] ?? 0);
      if ($pid <= 0) {
        $err[] = 'Ongeldige project-ID.';
      } else {
        $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->execute([$pid]);
        $ok = 'Project verwijderd (inclusief vertalingen, indien aanwezig).';
      }
    }
  }
}

// ===== Lijst projecten =====
$rows = [];
try {
  $rows = $pdo->query("
    SELECT p.id, p.slug, p.image_file, p.target_url, p.is_active, p.sort_order,
           COALESCE(tl.name, te.name, ta.name, p.slug) AS display_name
    FROM projects p
    LEFT JOIN project_i18n tl ON tl.project_id = p.id AND tl.lang = " . $pdo->quote(lang()) . "
    LEFT JOIN project_i18n te ON te.project_id = p.id AND te.lang = 'en'
    LEFT JOIN project_i18n ta ON ta.project_id = p.id
    GROUP BY p.id
    ORDER BY p.sort_order ASC, p.id ASC
  ")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  if ($e->getCode() === '42S02') {
    $rows = $pdo->query("
      SELECT id, slug, image_file, target_url, is_active, sort_order
      FROM projects
      ORDER BY sort_order ASC, id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as &$r) { $r['display_name'] = $r['slug']; }
  } else {
    throw $e;
  }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(lang()) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard — Projecten</title>
  <style>
    :root{
      --bg:#f8fafc; --card:#fff; --bd:#e5e7eb; --tx:#0f172a; --muted:#475569; --primary:#0ea5e9; --red:#dc2626;
    }
    *{box-sizing:border-box}
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:var(--bg);color:#0f172a}
    .wrap{max-width:1200px;margin:0 auto;padding:28px 16px 80px;}
    h1{margin:8px 0 18px;font-size:clamp(1.6rem,3.2vw,2.2rem)}

    .btn{display:inline-block;padding:10px 16px;border-radius:10px;font-weight:800;text-decoration:none;border:1px solid #e5e7eb;background:#fff;box-shadow:0 8px 24px rgba(0,0,0,.06);cursor:pointer}
    .btn.primary{background:#0ea5e9;color:#fff;border-color:transparent}
    .btn.danger{background:#dc2626;color:#fff;border-color:transparent}

    .cards{display:grid;gap:14px;grid-template-columns:1fr}
    @media(min-width:760px){.cards{grid-template-columns:repeat(2,1fr)}}
    @media(min-width:1040px){.cards{grid-template-columns:repeat(3,1fr)}}

    .card{border:1px solid #e5e7eb;border-radius:12px;background:#fff;overflow:hidden}
    .thumb{aspect-ratio:16/10;background:#00000010}
    .thumb img{width:100%;height:100%;object-fit:cover;display:block}
    .meta{padding:10px 12px;border-top:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;gap:10px}
    .muted{color:#475569;font-size:.92rem}

    .modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:none;align-items:center;justify-content:center;padding:20px;z-index:1000}
    .modal{max-width:900px;width:100%;background:#fff;border-radius:14px;overflow:auto;max-height:85vh;border:1px solid #e5e7eb;box-shadow:0 40px 120px rgba(0,0,0,.35)}
    .modal-header{padding:16px 18px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between}
    .modal-body{padding:16px 18px;display:grid;gap:16px}
    .grid-2{display:grid;gap:12px}
    @media(min-width:760px){.grid-2{grid-template-columns:1fr 1fr}}

    label{font-weight:700;font-size:.95rem}
    input[type=text], input[type=number], input[type=url], input[type=file]{width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:10px;background:#fff}
    .row{display:grid;gap:10px}
    .lang{display:grid;gap:8px;border:1px solid #e5e7eb;border-radius:12px;padding:12px}
    .flex{display:flex;gap:10px;flex-wrap:wrap}
    .right{margin-left:auto}
    .alert{padding:10px 12px;border-radius:10px}
    .alert.ok{background:#ecfeff;border:1px solid #a5f3fc}
    .alert.err{background:#fee2e2;border:1px solid #fecaca}
    .switch{display:flex;align-items:center;gap:8px}
  </style>
</head>
<body>
<?php
$navbar = __DIR__ . '/navbar.php';
if (is_file($navbar)) include $navbar;
?>
<div class="wrap">
  <h1>Dashboard</h1>

  <?php if ($ok): ?><div class="alert ok"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
  <?php if ($err): ?>
    <div class="alert err">
      <?php foreach ($err as $e): ?>
        <div>• <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <button class="btn primary" id="openProjects">Projecten</button>

  <h2 style="margin:22px 0 10px">Huidige projecten</h2>
  <div class="cards">
    <?php foreach ($rows as $r):
      $img = '/projectpictures/' . ltrim((string)$r['image_file'], '/');
      $title = $r['display_name'] ?: $r['slug'];
    ?>
      <div class="card">
        <div class="thumb"><img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>"></div>
        <div class="meta">
          <div>
            <div class="muted"><?= htmlspecialchars($title) ?></div>
            <div class="muted">#<?= (int)$r['id'] ?> • <?= $r['is_active'] ? 'active' : 'hidden' ?> • sort <?= (int)$r['sort_order'] ?></div>
          </div>
          <form method="post" onsubmit="return confirm('Verwijderen?');">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="action" value="delete_project">
            <input type="hidden" name="project_id" value="<?= (int)$r['id'] ?>">
            <button class="btn danger" type="submit">Verwijder</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="modal-backdrop" id="modalBackdrop" aria-hidden="true">
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="mdl-title">
    <div class="modal-header">
      <h3 id="mdl-title">Project toevoegen</h3>
      <button class="btn" id="closeModal" type="button">Sluiten</button>
    </div>
    <div class="modal-body">
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
        <input type="hidden" name="action" value="create_project">
        <input type="hidden" name="pref_lang" value="<?= htmlspecialchars(lang()) ?>">

        <div class="grid-2">
          <div class="row">
            <label for="slug">Slug</label>
            <input id="slug" name="slug" type="text" placeholder="acme-corp" required>
          </div>
          <div class="row">
            <label for="target_url">Website URL</label>
            <input id="target_url" name="target_url" type="url" placeholder="https://example.com" required>
          </div>
          <div class="row">
            <label for="sort_order">Sort order</label>
            <input id="sort_order" name="sort_order" type="number" value="0">
          </div>
          <div class="row switch">
            <input id="is_active" name="is_active" type="checkbox" checked>
            <label for="is_active">Actief</label>
          </div>
        </div>

        <div class="row">
          <label>Afbeelding</label>
          <div class="grid-2">
            <div>
              <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp">
              <div class="muted">Upload hier (aanbevolen). Toegestaan: JPG/PNG/WEBP.</div>
            </div>
            <div>
              <input type="text" name="image_file_text" placeholder="of bestandsnaam in /projectpictures (bv. acme.jpg)">
              <div class="muted">Gebruik dit als je al handmatig hebt geüpload.</div>
            </div>
          </div>
        </div>

        <div class="row">
          <label>Vertalingen (naam + optioneel hover-tekst)</label>
          <div class="grid-2">
            <?php foreach (['en'=>'English','nl'=>'Nederlands','tr'=>'Türkçe','de'=>'Deutsch','fr'=>'Français'] as $code=>$label): ?>
              <div class="lang">
                <strong><?= htmlspecialchars($label) ?> (<?= $code ?>)</strong>
                <input type="text" name="name_<?= $code ?>"  placeholder="Naam (<?= $code ?>)">
                <input type="text" name="hover_<?= $code ?>" placeholder="Hover-tekst (<?= $code ?>, opt.)">
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="flex">
          <button class="btn primary" type="submit">Opslaan</button>
          <button class="btn right" type="button" id="closeModal2">Annuleren</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
(function(){
  const btn = document.getElementById('openProjects');
  const backdrop = document.getElementById('modalBackdrop');
  const close1 = document.getElementById('closeModal');
  const close2 = document.getElementById('closeModal2');

  function open(){ backdrop.style.display = 'flex'; backdrop.setAttribute('aria-hidden','false'); }
  function close(){ backdrop.style.display = 'none'; backdrop.setAttribute('aria-hidden','true'); }

  btn?.addEventListener('click', open);
  close1?.addEventListener('click', close);
  close2?.addEventListener('click', close);
  backdrop?.addEventListener('click', (e)=>{ if(e.target===backdrop) close(); });
})();
</script>

<?php
$footer = __DIR__ . '/footer.php';
if (is_file($footer)) include $footer;
?>
</body>
</html>
