<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../config/i18n.php';

ensure_csrf();

$errors = [];
$info = "";

// Optional message after registration
if (isset($_GET['created'])) {
    $info = (lang()==='nl') ? "Account aangemaakt. Je kunt nu inloggen." : "Account created. You can log in now.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf']) || !check_csrf($_POST['csrf'])) {
        $errors[] = (lang()==='nl') ? "Ongeldige sessie. Probeer opnieuw." : "Invalid session. Please try again.";
    } else {
        $identity = trim($_POST['identity'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($identity === '' || $password === '') {
            $errors[] = (lang()==='nl')
                ? "Vul je gebruikersnaam/e-mail en wachtwoord in."
                : "Please enter your username/email and password.";
        } else {
            try {
                $pdo = db();
                $stmt = $pdo->prepare("
                    SELECT id, username, email, password
                    FROM users
                    WHERE username = ? OR email = ?
                    LIMIT 1
                ");
                $stmt->execute([$identity, $identity]);
                $user = $stmt->fetch();

                if (!$user || !password_verify($password, $user['password'])) {
                    $errors[] = (lang()==='nl') ? "Onjuiste inloggegevens." : "Incorrect credentials.";
                } else {
                    $_SESSION['user_id'] = (int)$user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['logged_in_at'] = time();

                    header('Location: ' . with_lang('/index.php'));
                    exit;
                }
            } catch (Throwable $e) {
                $errors[] = ((lang()==='nl') ? "Fout bij inloggen: " : "Login error: ") . htmlspecialchars($e->getMessage());
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(lang()) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= t('nav_login') ?> — <?= t('brand') ?></title>
<style>
  :root{
    --bg:#f8fafc; --panel:#ffffffcc; --border:#e2e8f0; --text:#0f172a; --muted:#64748b;
    --primary-300:#7dd3fc; --primary-500:#0ea5e9; --primary-600:#0284c7; --ring:rgba(14,165,233,.35);
  }
  *{box-sizing:border-box}
  body{
    margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
    background:
      radial-gradient(1200px 600px at -10% -10%, #e0f2fe 0%, transparent 60%),
      radial-gradient(900px 500px at 110% 0%, #e0f2fe 0%, transparent 60%),
      var(--bg);
    color:var(--text);
  }
  .shell{ min-height:100dvh; display:grid; place-items:center; padding:32px 16px; }
  .card{
    width:100%; max-width:520px; background:var(--panel); backdrop-filter:blur(10px);
    border:1px solid var(--border); border-radius:16px; box-shadow:0 20px 50px rgba(2,132,199,.08); padding:26px;
  }
  .brand{ display:flex; align-items:center; gap:10px; margin-bottom:10px; }
  .logo{ width:34px; height:34px; border-radius:10px; background:linear-gradient(135deg, var(--primary-300), var(--primary-600)); box-shadow:0 6px 18px rgba(2,132,199,.25); }
  h1{ margin:0; font-size:1.45rem; font-weight:800; letter-spacing:.2px; }
  p.lead{ margin:6px 0 18px; color:var(--muted); }

  label{font-weight:600; display:block; margin-bottom:6px;}
  .input{ width:100%; padding:12px; border:1px solid var(--border); background:#fff; border-radius:10px; font-size:1rem; transition:border-color .2s, box-shadow .2s; }
  .input:focus{ outline:none; border-color:var(--primary-500); box-shadow:0 0 0 4px var(--ring); }
  .row{ margin-bottom:14px; }

  .btn{
    width:100%; padding:12px 16px; border:1px solid var(--primary-600); background:var(--primary-600);
    color:#fff; border-radius:12px; font-weight:700; cursor:pointer;
    transition:background .2s, border-color .2s, transform .02s; box-shadow:0 8px 20px var(--ring);
  }
  .btn:hover{ background:var(--primary-500); border-color:var(--primary-500); }
  .btn:active{ transform:translateY(1px); }
  .msg{ padding:12px; border-radius:10px; margin-bottom:12px; border:1px solid; }
  .msg-info{ background:#ecfeff; color:#0e7490; border-color:#99f6e4; }
  .msg-err{ background:#fff1f2; color:#9f1239; border-color:#fecdd3; }
  .muted{ margin-top:10px; color:var(--muted); font-size:.95rem; }
  .muted a{ color:var(--primary-600); text-decoration:none; font-weight:700; }
  .muted a:hover{ text-decoration:underline; }
</style>
</head>
<body>
  <div class="shell">
    <div class="card" role="form" aria-labelledby="login-title">
      <div class="brand">
        <span class="logo" aria-hidden="true"></span>
        <h1 id="login-title"><?= t('nav_login') ?></h1>
      </div>
      <p class="lead"><?= (lang()==='nl') ? 'Log in om verder te gaan met ' . t('brand') . '.' : 'Log in to continue with ' . t('brand') . '.' ?></p>

      <?php if ($info): ?>
        <div class="msg msg-info"><?= htmlspecialchars($info) ?></div>
      <?php endif; ?>

      <?php if ($errors): ?>
        <div class="msg msg-err">
          <ul style="margin:0 0 0 18px; padding-left:0;">
            <?php foreach ($errors as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" autocomplete="off" novalidate>
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">

        <div class="row">
          <label for="identity"><?= (lang()==='nl') ? 'Gebruikersnaam of e-mail' : 'Username or email' ?></label>
          <input class="input" id="identity" name="identity" value="<?= htmlspecialchars($_POST['identity'] ?? '') ?>" required>
        </div>

        <div class="row">
          <label for="password"><?= (lang()==='nl') ? 'Wachtwoord' : 'Password' ?></label>
          <input class="input" type="password" id="password" name="password" required>
        </div>

        <button class="btn" type="submit"><?= t('nav_login') ?></button>
        <div class="muted">
          <?= (lang()==='nl') ? 'Nog geen account?' : 'No account yet?' ?>
          <a href="<?= with_lang('/Pages/register.php') ?>"><?= t('nav_register') ?></a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
