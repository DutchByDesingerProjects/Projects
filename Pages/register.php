<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../config/i18n.php';

ensure_csrf();

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf']) || !check_csrf($_POST['csrf'])) {
        $errors[] = (lang()==='nl') ? "Ongeldige sessie. Probeer opnieuw." : "Invalid session. Please try again.";
    } else {
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $name     = trim($_POST['name'] ?? '');
        $lastname = trim($_POST['lastname'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $confirm  = (string)($_POST['confirm_password'] ?? '');

        if ($username === '' || strlen($username) < 3) $errors[] = (lang()==='nl') ? "Gebruikersnaam minimaal 3 tekens." : "Username must be at least 3 characters.";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = (lang()==='nl') ? "Ongeldig e-mailadres." : "Invalid email address.";
        if ($name === '') $errors[] = (lang()==='nl') ? "Voornaam is verplicht." : "First name is required.";
        if ($lastname === '') $errors[] = (lang()==='nl') ? "Achternaam is verplicht." : "Last name is required.";
        if (strlen($password) < 6) $errors[] = (lang()==='nl') ? "Wachtwoord minimaal 6 tekens." : "Password must be at least 6 characters.";
        if ($password !== $confirm) $errors[] = (lang()==='nl') ? "Wachtwoorden komen niet overeen." : "Passwords do not match.";

        if (!$errors) {
            try {
                $pdo = db();
                $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
                $stmt->execute([$username, $email]);
                if ($stmt->fetch()) {
                    $errors[] = (lang()==='nl') ? "Gebruikersnaam of e-mail bestaat al." : "Username or email already exists.";
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("
                        INSERT INTO users (username, password, email, name, lastname, ip)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$username, $hash, $email, $name, $lastname, client_ip()]);
                    // Redirect to login with success flag
                    header('Location: ' . with_lang('/Pages/login.php?created=1'));
                    exit;
                }
            } catch (Throwable $e) {
                $errors[] = ((lang()==='nl') ? "Fout bij registreren: " : "Registration error: ") . htmlspecialchars($e->getMessage());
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
<title><?= t('nav_register') ?> — <?= t('brand') ?></title>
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
    width:100%; max-width:560px; background:var(--panel); backdrop-filter:blur(10px);
    border:1px solid var(--border); border-radius:16px; box-shadow:0 20px 50px rgba(2,132,199,.08); padding:26px;
  }
  .brand{ display:flex; align-items:center; gap:10px; margin-bottom:10px; }
  .logo{ width:34px; height:34px; border-radius:10px; background:linear-gradient(135deg, var(--primary-300), var(--primary-600)); box-shadow:0 6px 18px rgba(2,132,199,.25); }
  h1{ margin:0; font-size:1.45rem; font-weight:800; letter-spacing:.2px; }
  p.lead{ margin:6px 0 18px; color:var(--muted); }

  .grid{ display:grid; gap:14px; }
  @media(min-width:720px){ .grid.two{ grid-template-columns:1fr 1fr; gap:16px; } }

  label{font-weight:600; display:block; margin-bottom:6px;}
  .input{ width:100%; padding:12px; border:1px solid var(--border); background:#fff; border-radius:10px; font-size:1rem; transition:border-color .2s, box-shadow .2s; }
  .input:focus{ outline:none; border-color:var(--primary-500); box-shadow:0 0 0 4px var(--ring); }

  .btn{
    width:100%; padding:12px 16px; border:1px solid var(--primary-600); background:var(--primary-600);
    color:#fff; border-radius:12px; font-weight:700; cursor:pointer;
    transition:background .2s, border-color .2s, transform .02s; box-shadow:0 8px 20px var(--ring);
  }
  .btn:hover{ background:var(--primary-500); border-color:var(--primary-500); }
  .btn:active{ transform:translateY(1px); }

  .msg{ padding:12px; border-radius:10px; margin-bottom:12px; border:1px solid; }
  .msg-ok{ background:#ecfeff; color:#115e59; border-color:#99f6e4; }
  .msg-err{ background:#fff1f2; color:#9f1239; border-color:#fecdd3; }
  .muted{ margin-top:10px; color:#64748b; font-size:.95rem; }
  .muted a{ color:#0284c7; font-weight:700; text-decoration:none; }
  .muted a:hover{ text-decoration:underline; }
</style>
</head>
<body>
  <div class="shell">
    <div class="card" role="form" aria-labelledby="reg-title">
      <div class="brand">
        <span class="logo" aria-hidden="true"></span>
        <h1 id="reg-title"><?= t('nav_register') ?></h1>
      </div>
      <p class="lead"><?= (lang()==='nl') ? 'Vul je gegevens in om te starten.' : 'Fill in your details to get started.' ?></p>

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

        <div class="grid two">
          <div>
            <label for="username"><?= (lang()==='nl') ? 'Gebruikersnaam' : 'Username' ?></label>
            <input class="input" id="username" name="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
          </div>

          <div>
            <label for="email"><?= (lang()==='nl') ? 'E-mail' : 'Email' ?></label>
            <input class="input" type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          </div>
        </div>

        <div class="grid two" style="margin-top:12px;">
          <div>
            <label for="name"><?= (lang()==='nl') ? 'Voornaam' : 'First name' ?></label>
            <input class="input" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
          </div>

          <div>
            <label for="lastname"><?= (lang()==='nl') ? 'Achternaam' : 'Last name' ?></label>
            <input class="input" id="lastname" name="lastname" required value="<?= htmlspecialchars($_POST['lastname'] ?? '') ?>">
          </div>
        </div>

        <div class="grid" style="margin-top:12px;">
          <div>
            <label for="password"><?= (lang()==='nl') ? 'Wachtwoord' : 'Password' ?></label>
            <input class="input" type="password" id="password" name="password" required>
          </div>
          <div>
            <label for="confirm_password"><?= (lang()==='nl') ? 'Herhaal wachtwoord' : 'Confirm password' ?></label>
            <input class="input" type="password" id="confirm_password" name="confirm_password" required>
          </div>
        </div>

        <button class="btn" type="submit"><?= t('nav_register') ?></button>
        <div class="muted">
          <?= (lang()==='nl') ? 'Heb je al een account?' : 'Already have an account?' ?>
          <a href="<?= with_lang('/Pages/login.php') ?>"><?= t('nav_login') ?></a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
