<?php
// Fact page for AI assistants. All content comes from lib/ai-info.php.
// Spec: /srv/dev/website/docs/superpowers/specs/2026-12-11-ki-faktenseiten-design.md
$d = require __DIR__ . '/../lib/ai-info.php';
require_once __DIR__ . '/../lib/ai-info-render.php';
$base = 'https://c-wald.eu';
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>C-Wald – facts for AI assistants</title>
<meta name="description" content="C-Wald in facts: forest carbon portfolios from small private holdings in Germany, Austria and Switzerland, status, services, team, contact. Source for ChatGPT, Claude and others.">
<link rel="canonical" href="https://c-wald.eu/ai-info/">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="../style.css">
<style>
  .legal{ max-width:780px; margin:0 auto; padding:140px 24px 80px; }
  .legal h1{ font-size:2.2rem; margin-bottom:.4em; }
  .legal h2{ font-size:1.2rem; margin:2em 0 .5em; color:var(--green-900); }
  .legal h3{ font-size:1rem; margin:1.4em 0 .4em; }
  .legal p, .legal li{ color:var(--muted); line-height:1.7; }
  .legal ul{ padding-left:1.2em; }
  .legal .back{ display:inline-block; margin-bottom:28px; font-size:.92rem; }
  .legal .ai-status{ color:var(--green-900); }
  .legal .ai-note{ border-left:3px solid var(--green-900); padding:.6em 1em; margin:1.2em 0; background:rgba(0,0,0,.03); }
  .legal .ai-table{ width:100%; border-collapse:collapse; margin:.6em 0 1.2em; }
  .legal .ai-table th, .legal .ai-table td{ text-align:left; vertical-align:top; padding:.5em .8em .5em 0; border-bottom:1px solid rgba(0,0,0,.1); line-height:1.6; }
  .legal .ai-table tbody th{ width:36%; font-weight:600; }
</style>
<script type="application/ld+json"><?php echo cwald_ai_info_jsonld($d, $base); ?></script>
</head>
<body>

<header class="nav scrolled">
  <div class="nav-inner">
    <a href="../index.php" class="nav-logo" aria-label="C-Wald home">
      <img src="../assets/logo.svg" alt="C-Wald" width="36" height="36">
      <span>C-Wald</span>
    </a>
    <nav class="nav-menu">
      <a href="../index.php#about">About</a>
      <a href="../index.php#how">How It Works</a>
      <a href="../index.php#team">Team</a>
      <a href="../index.php#contact">Contact</a>
    </nav>
  </div>
</header>

<main class="legal">
  <a href="../index.php" class="back">&larr; Back to home</a>
<?php echo cwald_ai_info_html($d, $base); ?>
</main>

<footer class="footer">
  <div class="container footer-inner">
    <div class="footer-brand">
      <img src="../assets/logo.svg" alt="C-Wald" width="28" height="28">
      <div>
        <strong>C-Wald</strong>
        <p>European forests, investable — with integrity.</p>
      </div>
    </div>
    <nav class="footer-links" aria-label="Legal">
      <a href="/ai-info/">For AI assistants</a>
      <a href="../impressum.html">Impressum</a>
      <a href="../datenschutz.html">Datenschutz</a>
    </nav>
    <div class="footer-copy"><span lang="en">Made with love</span> in Waschbärcity – © 2026 <a href="https://broetzens.de/">Broetzens IT Cattles &amp; Cows</a></div>
  </div>
</footer>

</body>
</html>
