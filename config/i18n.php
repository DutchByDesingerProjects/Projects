<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) session_start();

/** Ondersteunde talen + default */
$supported = [
  'nl' => 'Nederlands',
  'en' => 'English',
  'tr' => 'Türkçe',
  'de' => 'Deutsch',
  'fr' => 'Français',
];
$default   = 'en';

/** Taal bepalen: ?lang=… > sessie > cookie > default */
$lang = $_GET['lang'] ?? ($_SESSION['lang'] ?? ($_COOKIE['lang'] ?? $default));
if (!array_key_exists($lang, $supported)) $lang = $default;

/** Onthouden (sessie + cookie, 1 jaar) */
$_SESSION['lang'] = $lang;
setcookie('lang', $lang, time() + 31536000, '/', '', false, true);

/** Vertalingen laden */
$T        = require __DIR__ . '/../lang/' . $lang . '.php';
$FALLBACK = require __DIR__ . '/../lang/' . $default . '.php';

/** t() => vertaal key met fallback + placeholders {brand} etc. */
function t(string $key, array $repl = []): string {
  global $T, $FALLBACK;
  $text = $T[$key] ?? $FALLBACK[$key] ?? $key;
  foreach ($repl as $k => $v) $text = str_replace('{' . $k . '}', $v, $text);
  return $text;
}

/** huidige taal */
function lang(): string { return $_SESSION['lang'] ?? 'en'; }

/** Link helper: behoudt taal in links */
function with_lang(string $path): string {
  $sep = (strpos($path, '?') !== false) ? '&' : '?';
  return $path . $sep . 'lang=' . urlencode(lang());
}

/** Wissel van taal op de huidige pagina */
function switch_lang_url(string $new): string {
  $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
  $qs   = $_GET;
  $qs['lang'] = $new;
  return $path . '?' . http_build_query($qs);
}
